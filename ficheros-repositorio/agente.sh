#!/bin/bash

# IP del servidor
SERVIDOR_IP=192.168.10.1

# - Preparación para apagado remoto

# 1. Crear usuario remoto si no existe
if ! id remoto &>/dev/null; then
  echo "Creando usuario remoto..."
  sudo adduser --disabled-password --gecos "" remoto
  echo "remoto:PasswordSegura123" | sudo chpasswd
fi

#   Dar permisos sudo para shutdown/poweroff/reboot sin contraseña

SUDO_LINE='remoto ALL=(ALL) NOPASSWD: /sbin/shutdown, /sbin/poweroff, /sbin/reboot'
if ! sudo grep -qF "$SUDO_LINE" /etc/sudoers; then
  echo "Configurando sudoers para usuario remoto..."
  echo "$SUDO_LINE" | sudo EDITOR='tee -a' visudo >/dev/null
fi

# Asegurar que SSH en el cliente esta instalado y activo
if ! dpkg -s openssh-server >/dev/null 2>&1; then
  echo "Instalando openssh-server..."
  sudo apt-get update -y
  sudo apt-get install -y openssh-server
fi

sudo systemctl enable ssh >/dev/null 2>&1 || true
sudo systemctl start ssh >/dev/null 2>&1 || true

#  Recolección de datos del equipo

HOST=$(hostname)
IP=$(hostname -I | awk '{print $1}')
CPU=$(lscpu | grep "Model name" | cut -d: -f2 | xargs | tr -d '\n')
RAM_GB=$(free -m | awk '/Mem:/ {printf "%d", $2/1024}')
SO_VERSION=$(lsb_release -ds 2>/dev/null || grep PRETTY_NAME /etc/os-release | cut -d'"' -f2)
USUARIOS_ACTUALES=$(who | wc -l)

# Lista de usuarios conectados  JSON
#   sudo apt install jq -y para verificar si coinciden con los de la web
if ! command -v jq >/dev/null 2>&1; then
  echo "Instalando jq..."
  sudo apt-get update -y
  sudo apt-get install -y jq
fi

ULTIMOS_USUARIOS=$(who | awk '{print $1}' | jq -R . | jq -s .)

#  Construir Json & Json

JSON=$(cat <<EOF
{
  "hostname": "$HOST",
  "ip": "$IP",
  "cpu": "$CPU",
  "ram_gb": $RAM_GB,
  "so_version": "$SO_VERSION",
"usuarios_actuales": $USUARIOS_ACTUALES,
  "ultimos_usuarios": $ULTIMOS_USUARIOS
}
EOF
)

# Enviar al servidor la info

curl -s -X POST \
  -H "Content-Type: application/json" \
  -d "$JSON" \
  "http://$SERVIDOR_IP/api/report.php"

echo