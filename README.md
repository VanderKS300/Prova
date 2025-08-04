# 🌱 EcoColeta - Sistema de Agendamento de Coleta Seletiva

Sistema web completo para agendamento de coleta de materiais recicláveis com interface moderna e banco de dados PostgreSQL robusto.

![Status](https://img.shields.io/badge/Status-Funcionando-brightgreen)
![PHP](https://img.shields.io/badge/PHP-8.1-blue)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14-blue)
![Docker](https://img.shields.io/badge/Docker-Ready-blue)

## 📋 Índice

- [Sobre o Projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Tecnologias](#tecnologias)
- [Pré-requisitos](#pré-requisitos)
- [Instalação](#instalação)
- [Como Usar](#como-usar)
- [Estrutura do Banco](#estrutura-do-banco)
- [Validações](#validações)
- [Comandos Úteis](#comandos-úteis)
- [Solução de Problemas](#solução-de-problemas)
- [Contribuindo](#contribuindo)

## 🌿 Sobre o Projeto

O **EcoColeta** é um sistema web desenvolvido para facilitar o agendamento de coleta seletiva domiciliar. O sistema permite que cidadãos agendem a coleta de materiais recicláveis de forma simples e organizada, enquanto administradores podem gerenciar todos os agendamentos através de um painel administrativo.

### 🎯 Objetivos
- Promover a reciclagem e sustentabilidade
- Facilitar o processo de coleta seletiva
- Organizar logisticamente as coletas
- Fornecer rastreabilidade através de protocolos únicos

## ✨ Funcionalidades

### 👤 Para Cidadãos
- ✅ **Agendamento simples** de coleta com formulário intuitivo
- ✅ **Validação automática** de datas (mínimo 2 dias úteis)
- ✅ **Protocolo único** gerado para cada agendamento
- ✅ **Consulta de status** através do protocolo
- ✅ **Múltiplos tipos** de materiais recicláveis
- ✅ **Interface responsiva** para mobile e desktop

### 👨‍💼 Para Administradores
- ✅ **Painel administrativo** completo
- ✅ **Gerenciamento de agendamentos** (aprovar/rejeitar)
- ✅ **Busca e filtros** avançados
- ✅ **Relatórios** de coletas realizadas
- ✅ **Sistema de login** seguro
- ✅ **Interface visual** através do NocoDb

## 🛠️ Tecnologias

### Backend
- **PHP 8.1** - Linguagem principal
- **PostgreSQL 14** - Banco de dados
- **Apache 2.4** - Servidor web
- **PDO** - Camada de abstração do banco

### Frontend
- **HTML5** - Estrutura
- **CSS3** - Estilização moderna
- **JavaScript** - Interatividade
- **Design Responsivo** - Mobile-first

### DevOps
- **Docker** - Containerização
- **Docker Compose** - Orquestração
- **NocoDb** - Interface visual do banco

## 📋 Pré-requisitos

- **Docker** 20.10 ou superior
- **Docker Compose** 2.0 ou superior
- **Portas disponíveis**: 80, 5432, 8080

### Verificar instalação:
```bash
docker --version
docker-compose --version
```

## 🚀 Instalação

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd Prova
```

### 2. Inicie os containers
```bash
docker-compose -f database/docker-compose.yml up -d --build
```

### 3. Execute scripts do banco (se necessário)
```bash
# Copiar e executar scripts de inicialização
docker cp database/init.sql minha-base-sql:/tmp/init.sql
docker exec minha-base-sql psql -U reciclagem -d reciclagem -f /tmp/init.sql

docker cp database/seeds.sql minha-base-sql:/tmp/seeds.sql
docker exec minha-base-sql psql -U reciclagem -d reciclagem -f /tmp/seeds.sql
```

### 4. Verificar funcionamento
```bash
# Executar teste de conexão
docker exec database-app-1 php test_agendamento.php
```

## 🌐 Como Usar

### Acessos
- **Aplicação Principal**: http://localhost
- **Painel Administrativo**: http://localhost/login.php
- **NocoDb (Gerencial)**: http://localhost:8080

### Credenciais Padrão
| Tipo | Email | Senha |
|------|-------|-------|
| Administrador | admin@recicla.com | admin123 |

### Fluxo do Cidadão
1. **Acesse** http://localhost
2. **Preencha** o formulário com seus dados
3. **Selecione** os tipos de materiais recicláveis
4. **Escolha** uma data (mínimo 2 dias úteis)
5. **Clique** em "Agendar Coleta"
6. **Anote** o protocolo gerado
7. **Consulte** o status quando necessário

### Fluxo do Administrador
1. **Acesse** http://localhost/login.php
2. **Faça login** com as credenciais
3. **Visualize** todos os agendamentos
4. **Gerencie** status e justificativas
5. **Use filtros** para organizar a visualização

## �️ Estrutura do Banco de Dados

### Tabela: `agendamentos`
```sql
CREATE TABLE agendamentos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    endereco TEXT NOT NULL,
    materiais TEXT NOT NULL,
    data_coleta DATE NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    protocolo VARCHAR(30) UNIQUE NOT NULL,
    status VARCHAR(20) DEFAULT 'Pendente',
    justificativa TEXT,
    atualizado_em TIMESTAMP
);
```

### Tabela: `administradores`
```sql
CREATE TABLE administradores (
    id SERIAL PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
);
```

### Status Disponíveis
- **Pendente** - Aguardando aprovação
- **Agendado** - Aprovado e agendado
- **Realizado** - Coleta concluída
- **Cancelado** - Cancelado pelo administrador

## ✅ Validações Implementadas

### Campos Obrigatórios
- ✅ Nome completo
- ✅ Endereço completo
- ✅ Pelo menos um tipo de material
- ✅ Data de coleta
- ✅ Telefone de contato

### Validações de Formato
- ✅ **Telefone**: (XX) XXXXX-XXXX ou (XX) XXXX-XXXX
- ✅ **Email**: Formato válido (opcional)
- ✅ **Data**: Mínimo 2 dias úteis após hoje
- ✅ **Protocolo**: Único e automático

### Regras de Negócio
- 📅 **Data mínima**: 2 dias úteis após a solicitação
- 🚫 **Fins de semana**: Ajuste automático para próximo dia útil
- 📞 **Telefone formatado**: Máscara aplicada automaticamente
- 🔒 **Protocolo único**: Gerado automaticamente

## 🛠️ Comandos Úteis

### Gerenciamento de Containers
```bash
# Iniciar todos os serviços
docker-compose -f database/docker-compose.yml up -d

# Parar todos os serviços
docker-compose -f database/docker-compose.yml down

# Reconstruir aplicação
docker-compose -f database/docker-compose.yml build --no-cache app

# Ver logs da aplicação
docker-compose -f database/docker-compose.yml logs app

# Ver logs do banco
docker-compose -f database/docker-compose.yml logs db

# Status dos containers
docker-compose -f database/docker-compose.yml ps
```

### Acesso aos Containers
```bash
# Acessar container da aplicação
docker exec -it database-app-1 bash

# Acessar PostgreSQL
docker exec -it minha-base-sql psql -U reciclagem -d reciclagem

# Executar comandos PHP
docker exec database-app-1 php -v
```

### Backup e Restore
```bash
# Fazer backup do banco
docker exec minha-base-sql pg_dump -U reciclagem reciclagem > backup_$(date +%Y%m%d).sql

# Restaurar backup
docker exec -i minha-base-sql psql -U reciclagem -d reciclagem < backup.sql
```

### Testes
```bash
# Testar conexão com banco
docker exec database-app-1 php test_agendamento.php

# Verificar estrutura do banco
docker exec minha-base-sql psql -U reciclagem -d reciclagem -c "\dt"

# Ver últimos agendamentos
docker exec minha-base-sql psql -U reciclagem -d reciclagem -c "SELECT nome, protocolo, status FROM agendamentos ORDER BY id DESC LIMIT 5;"
```

## � Solução de Problemas

### Erro de Conexão com Banco
```bash
# Verificar se containers estão rodando
docker-compose -f database/docker-compose.yml ps

# Restart do banco
docker-compose -f database/docker-compose.yml restart db

# Verificar logs do banco
docker-compose -f database/docker-compose.yml logs db
```

### Porta em Uso
```bash
# Verificar portas em uso
netstat -tlnp | grep :80
netstat -tlnp | grep :5432

# Alterar portas no docker-compose.yml se necessário
```

### Aplicação não Carrega
```bash
# Verificar permissões
docker exec database-app-1 ls -la /var/www/html/

# Reiniciar aplicação
docker-compose -f database/docker-compose.yml restart app

# Verificar logs do Apache
docker exec database-app-1 tail -f /var/log/apache2/error.log
```

### Banco sem Dados
```bash
# Recriar tabelas
docker cp database/init.sql minha-base-sql:/tmp/init.sql
docker exec minha-base-sql psql -U reciclagem -d reciclagem -f /tmp/init.sql

# Inserir dados de exemplo
docker cp database/seeds.sql minha-base-sql:/tmp/seeds.sql
docker exec minha-base-sql psql -U reciclagem -d reciclagem -f /tmp/seeds.sql
```

## 📁 Estrutura do Projeto

```
├── controllers/              # Lógica de processamento
│   ├── agendar.php          # Processa agendamentos
│   ├── login_process.php    # Autenticação
│   └── atualizar_status.php # Atualiza status
├── database/                # Configuração do banco
│   ├── docker-compose.yml  # Orquestração dos containers
│   ├── init.sql            # Criação das tabelas
│   └── seeds.sql           # Dados iniciais
├── includes/                # Arquivos de configuração
│   ├── db.php              # Conexão com banco
│   ├── functions.php       # Funções auxiliares
│   └── header.php          # Cabeçalho HTML
├── public/                  # Arquivos públicos
│   ├── index.php           # Página inicial
│   ├── login.php           # Página de login
│   ├── dashboard.php       # Painel administrativo
│   ├── css/                # Estilos
│   └── js/                 # Scripts JavaScript
├── docs/                   # Documentação
├── Dockerfile              # Configuração do container
└── README.md               # Este arquivo
```

## 🤝 Contribuindo

1. **Fork** o projeto
2. **Crie** uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. **Commit** suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. **Push** para a branch (`git push origin feature/AmazingFeature`)
5. **Abra** um Pull Request

### Padrões de Código
- Use **PSR-12** para PHP
- **Comente** código complexo
- **Teste** antes de fazer commit
- **Documente** novas funcionalidades

## 📝 Changelog

### v1.0.0 (2025-08-03)
- ✅ Sistema completo de agendamentos
- ✅ Painel administrativo
- ✅ Validações de negócio
- ✅ Containerização com Docker
- ✅ Interface do NocoDb
- ✅ Testes automatizados

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 👥 Autores

- **Desenvolvimento** - Equipe EcoColeta
- **Infraestrutura** - Docker & PostgreSQL

## 🆘 Suporte

Em caso de problemas:

1. **Verifique** os logs dos containers
2. **Consulte** a seção de solução de problemas
3. **Execute** os testes de conexão
4. **Abra** uma issue no repositório

---

<div align="center">

**🌱 EcoColeta - Construindo um futuro mais sustentável, um agendamento por vez! 🌱**

[![Feito com ❤️](https://img.shields.io/badge/Feito%20com-❤️-red)]()
[![PHP](https://img.shields.io/badge/PHP-8.1-777BB4)]()
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14-336791)]()

</div>
