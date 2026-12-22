#!/usr/bin/env bash
# ============================================================
# Publica el prototipo de la home en la VM (sitio estático).
# Uso:
#   ./deploy.sh                       # usa los valores por defecto
#   HOST=1.2.3.4 PORT=22 ./deploy.sh  # otro host/puerto
# ============================================================
set -euo pipefail

HOST="${HOST:-cis-for.sytes.net}"
PORT="${PORT:-22114}"
USER_SSH="${USER_SSH:-usercis}"
SERVER_NAME="${SERVER_NAME:-$HOST}"
REMOTE_DIR="${REMOTE_DIR:-/var/www/prototipo}"

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
LOCAL_FILE="$SCRIPT_DIR/v0.1/index.html"

if [[ ! -f "$LOCAL_FILE" ]]; then
  echo "✗ No encuentro $LOCAL_FILE" >&2
  exit 1
fi

SSH_OPTS=(-p "$PORT" -o StrictHostKeyChecking=accept-new -o ConnectTimeout=15)

echo "→ 1/4 Copiando el prototipo a $USER_SSH@$HOST:$PORT"
scp "${SSH_OPTS[@]}" "$LOCAL_FILE" "$USER_SSH@$HOST:/tmp/index.html"

echo "→ 2/4 Instalando en $REMOTE_DIR y configurando nginx"
REMOTE_SCRIPT=$(cat <<EOF
set -e
sudo mkdir -p "$REMOTE_DIR"
sudo install -m 644 -o www-data -g www-data /tmp/index.html "$REMOTE_DIR/index.html"
sudo tee /etc/nginx/sites-available/prototipo >/dev/null <<'NGINXCONF'
server {
    listen 80;
    listen [::]:80;
    server_name $SERVER_NAME;
    root $REMOTE_DIR;
    index index.html;
    location / { try_files \$uri \$uri/ =404; }
    add_header Cache-Control "no-store";
    add_header X-Content-Type-Options "nosniff";
    add_header X-Frame-Options "DENY";
}
NGINXCONF
sudo ln -sf /etc/nginx/sites-available/prototipo /etc/nginx/sites-enabled/prototipo
sudo nginx -t
sudo systemctl reload nginx
EOF
)
printf '%s\n' "$REMOTE_SCRIPT" | ssh -t "${SSH_OPTS[@]}" "$USER_SSH@$HOST" 'bash -s'

echo "→ 3/4 Verificando desde la VM"
ssh "${SSH_OPTS[@]}" "$USER_SSH@$HOST" \
  "curl -fsSI http://localhost | head -1 && echo 'OK: nginx responde'"

echo
echo "✓ Listo."
echo "  Local:   http://$SERVER_NAME"
echo "  Archivo: $REMOTE_DIR/index.html"
echo
echo "  Si no abre desde afuera, falta redirigir el puerto 80 del router a esta VM."
