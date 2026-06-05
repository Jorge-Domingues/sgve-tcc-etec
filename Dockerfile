FROM php:8.2-apache

# Instalar extensões necessárias para o MariaDB/MySQL
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Instalar cliente MySQL (usado pelo entrypoint para aguardar e migrar o banco)
RUN apt-get update && apt-get install -y default-mysql-client && rm -rf /var/lib/apt/lists/*

# Habilitar o mod_rewrite do Apache (comum em projetos PHP)
RUN a2enmod rewrite

# Definir o diretório de trabalho
WORKDIR /var/www/html

# Copiar os arquivos do projeto para o container
COPY . /var/www/html/

# Copiar e dar permissão de execução ao script de entrypoint
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Ajustar as permissões dos arquivos do projeto
RUN chown -R www-data:www-data /var/www/html

# Usar o entrypoint customizado
ENTRYPOINT ["/entrypoint.sh"]
