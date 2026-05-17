#!/bin/bash

# --- CONFIGURACIÓN DE RUTAS ---
BASE_PATH="/root/amego-infra/clientes"
PLANTILLA_WEB="/opt/amego/servicios/menu_web"

if [ $# -ne 2 ]; then
    echo "Uso: $0 <nombre_cliente> <puerto>"
    exit 1
fi

CLIENTE=$1
PUERTO=$2
DOMINIO="${CLIENTE}.amegohostings.es"
PATH_CLIENTE="${BASE_PATH}/${CLIENTE}"

echo "Iniciando despliegue para: $DOMINIO"

# 1. Limpieza total de intentos fallidos
podman rm -f "web-${CLIENT_NAME}" 2>/dev/null || true
rm -rf "$PATH_CLIENTE"

# 2. Crear directorio y copiar plantilla
mkdir -p "$PATH_CLIENTE"
if [ -d "$PLANTILLA_WEB" ]; then
    # Copiamos todo el contenido de la plantilla a la carpeta del cliente
    cp -ar "$PLANTILLA_WEB/." "$PATH_CLIENTE/"
    echo "Plantilla copiada correctamente."
else
    echo "ERROR: No se encuentra la plantilla en $PLANTILLA_WEB"
    exit 1
fi

# 3. CREAR EL ARCHIVO .ENV
cat <<EOF > "$PATH_CLIENTE/.env"
CLIENT_NAME=${CLIENTE}
PORT=${PUERTO}
EOF

# 4. Ajustar permisos ANTES de levantar (Crucial para que Podman vea 'www')
chmod -R 755 "$PATH_CLIENTE"

# 5. Levantar con podman-compose
# Entramos físicamente en la carpeta para que las rutas ./www funcionen
cd "$PATH_CLIENTE" || exit

echo "Ejecutando podman-compose desde: $(pwd)"
# Usamos -p para dar un nombre de proyecto único
podman-compose -p "$CLIENTE" up -d

# 6. Configurar Nginx y recargar
NGINX_CONF="/etc/nginx/sites-enabled/${CLIENTE}.conf"
sudo bash -c "cat <<'EOF' > $NGINX_CONF
server {
    listen 80;
    server_name ${DOMINIO};

    location / {
        proxy_pass http://127.0.0.1:${PUERTO};
        proxy_set_header Host \$host;
        proxy_set_header X-Real-IP \$remote_addr;
        proxy_set_header X-Forwarded-For \$proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto \$scheme;
    }
}
EOF"

sudo systemctl reload nginx
echo "Despliegue de $DOMINIO completado en puerto $PUERTO"
