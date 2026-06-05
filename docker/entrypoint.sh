#!/bin/bash
set -e

# =============================================================
# SGVE - Entrypoint do container PHP
# Aguarda o banco de dados ficar disponível antes de iniciar
# o Apache e então executa a migração se necessário.
# =============================================================

DB_HOST="${DB_HOST:-localhost}"
DB_USER="${DB_USER:-root}"
DB_PASSWORD="${DB_PASSWORD:-root_password}"
DB_NAME="${DB_NAME:-sgve}"
MIGRATION_FILE="/var/www/html/database/sgve_estrutura_completa.sql"

echo ">>> [SGVE] Aguardando banco de dados em ${DB_HOST}..."

# Espera até o banco aceitar conexões (máx. 60 segundos)
MAX_TRIES=30
COUNT=0
until mysqladmin ping -h"${DB_HOST}" -u"${DB_USER}" -p"${DB_PASSWORD}" --silent 2>/dev/null; do
    COUNT=$((COUNT + 1))
    if [ "$COUNT" -ge "$MAX_TRIES" ]; then
        echo ">>> [SGVE] ERRO: Banco de dados não respondeu após ${MAX_TRIES} tentativas. Abortando."
        exit 1
    fi
    echo ">>> [SGVE] Banco ainda não disponível... tentativa ${COUNT}/${MAX_TRIES}"
    sleep 2
done

echo ">>> [SGVE] Banco de dados disponível!"

# Verifica se as tabelas já existem (evita rodar a migração mais de uma vez)
TABLE_COUNT=$(mysql -h"${DB_HOST}" -u"${DB_USER}" -p"${DB_PASSWORD}" "${DB_NAME}" \
    -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='${DB_NAME}';" \
    --skip-column-names 2>/dev/null || echo "0")

if [ "$TABLE_COUNT" -eq "0" ]; then
    echo ">>> [SGVE] Banco vazio detectado. Executando migração..."
    mysql -h"${DB_HOST}" -u"${DB_USER}" -p"${DB_PASSWORD}" "${DB_NAME}" < "${MIGRATION_FILE}"
    echo ">>> [SGVE] Migração concluída com sucesso!"
else
    echo ">>> [SGVE] Banco já inicializado (${TABLE_COUNT} tabelas encontradas). Pulando migração."
fi

echo ">>> [SGVE] Iniciando Apache..."
exec apache2-foreground
