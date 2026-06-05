# SGVE — Sistema de Gerenciamento de Vagas de Estacionamento

> Projeto de TCC desenvolvido no curso de **Informática** da **ETEC**, aplicando conhecimentos de IoT, programação backend com PHP e banco de dados relacional.

---

## Sobre o Projeto

O SGVE é um sistema web para monitoramento em tempo real de vagas de estacionamento, desenvolvido como Trabalho de Conclusão de Curso (TCC) no curso técnico de Informática da ETEC.

O projeto integra hardware e software para resolver um problema prático: identificar quais vagas de um estacionamento estão ocupadas ou disponíveis, exibindo essa informação em um dashboard acessível pelo navegador.

---

## Tecnologias Aplicadas

### Hardware / IoT
- **ESP32** — microcontrolador responsável por ler os sensores e enviar os dados via rede
- **Sensores de presença** — detectam a ocupação de cada vaga
- Comunicação via **HTTP** entre o ESP32 e o backend

### Backend
- **PHP 8.2** — linguagem principal do servidor
- **API REST** — endpoints para receber dados do hardware e servir o frontend
- **Autenticação por token** (API Key) para comunicação com o Arduino
- **Sessões PHP** para autenticação de usuários

### Banco de Dados
- **MariaDB** — banco de dados relacional
- Triggers para automação do histórico de ocupação
- Chaves estrangeiras para integridade referencial

### Infraestrutura
- **Docker** e **Docker Compose** — containerização do ambiente completo
- **Apache** — servidor web

---

## Funcionalidades

- Login com controle de níveis de permissão (Nível 1, 2 e 3)
- Visualização em tempo real das vagas (ocupada / disponível)
- Dashboard com métricas e KPIs do estacionamento
- Histórico de ocupação por vaga
- Cadastro e gerenciamento de sensores
- Cadastro e gerenciamento de usuários
- API para integração com o hardware ESP32

---

## Modos de Operação do Firmware (ESP32)

O projeto disponibiliza dois tipos de firmware para o ESP32, adequando-se a diferentes cenários de conexão:

### 1. Modo AP (Access Point) - `firmware_AP.ino`
O ESP32 cria sua própria rede Wi-Fi (ex: `SGVE_CONTROL`). A máquina que hospeda o servidor PHP deve se conectar a esta rede.
- **Vantagem:** Possui um *Captive Portal* que reconhece o IP do servidor automaticamente. Não é preciso configurar IP da máquina ou senha de rede no código do ESP32.
- **Cenário Ideal:** Demonstrações, testes rápidos ou locais sem infraestrutura de rede prévia.

### 2. Modo STA (Station) - `Firmaware_STA.ino` (ou padrão)
O ESP32 se conecta a uma rede Wi-Fi já existente (como o roteador do estacionamento).
- **Característica:** Requer a configuração das credenciais do Wi-Fi e exige que você **informe manualmente no código o IP do servidor** (o endereço da máquina local onde o sistema/Docker está rodando).
- **Cenário Ideal:** Instalação definitiva onde os sensores e o servidor compartilham a mesma rede local com acesso à internet.

---

## Como Executar

### Pré-requisitos
- [Docker](https://www.docker.com/) instalado

### 1. Clone o repositório
```bash
git clone <url-do-repositorio>
cd SGVE
```

### 2. Configure as variáveis de ambiente
```bash
cp .env.example .env
# Edite o .env com suas configurações
```

### 3. Suba os containers
```bash
docker compose up --build
```

O sistema irá automaticamente:
- Subir o banco de dados MariaDB
- Aguardar o banco estar pronto
- Executar a migração do banco na primeira execução
- Iniciar o servidor Apache com PHP

### 4. Acesse o sistema
```
http://localhost:8080
```

**Usuário padrão:**
| Campo | Valor |
|---|---|
| Login | `admin` |
| Senha | `admin123` |

> ⚠️ Altere a senha padrão após o primeiro acesso.

---

## Fluxo do Sistema

```
ESP32 lê os sensores de presença
    ↓
Envia dados via HTTP para a API (com autenticação por token)
    ↓
Backend PHP valida e persiste no MariaDB
    ↓
Triggers atualizam o histórico automaticamente
    ↓
Frontend consome a API e exibe no dashboard em tempo real
```

---

*Desenvolvido como TCC do curso técnico de Informática — ETEC*
