FROM php:8.1-apache

# Instalar dependências do sistema para pdo_pgsql
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && rm -rf /var/lib/apt/lists/*

# Instalar extensões PHP necessárias
RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install pdo pdo_pgsql

# Habilitar módulo rewrite do Apache
RUN a2enmod rewrite

# Copiar todos os arquivos da aplicação
COPY . /tmp/app
# Remover arquivos que não precisamos e copiar para o diretório correto
RUN rm -rf /tmp/app/database /tmp/app/docs /tmp/app/README.md /tmp/app/*.md && \
    cp -r /tmp/app/* /var/www/html/ && \
    rm -rf /tmp/app

# Configurar permissões
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80


