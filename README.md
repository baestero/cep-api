# API CEP – CakePHP 5

## Descrição

API simples para consulta de CEPs utilizando o serviço público [ViaCEP](https://viacep.com.br/).

-   Endpoint: **GET** `/api/cep/{cep}`
-   Retorna informações de endereço em **JSON padronizado**
-   Trata erros de CEP inválido, não encontrado e indisponibilidade do serviço externo

---

## Instalação com Docker

Este projeto pode ser executado utilizando Docker, sem necessidade de instalar PHP,
Composer ou dependências na máquina local.

### Pré-requisitos

-   Docker
-   Docker Compose

---

## Subir o projeto

Na raiz do projeto, execute:

```bash
docker compose up -d --build
```

Em seguida, instale as dependências dentro do container:

```bash
docker compose exec app composer install
```

Durante esse processo, o CakePHP pode solicitar a configuração de permissões das pastas necessárias para execução:

```bash
Set Folder Permissions? (Default to Y) [Y,n]
```

Basta pressionar **Enter** ou digitar **Y** para continuar.

---

A aplicação estará disponível em:

```bash
http://localhost:8080

```

Exemplo de consulta de CEP

```bash
http://localhost:8080/api/cep/01001000

```

---

### Parar o projeto

```bash
docker compose down
```

---

### Subir novamente (sem rebuild)

Caso não tenha alterado o Dockerfile:

```bash
docker compose up -d
```

---

### Observações

-   Alterações no código PHP são refletidas automaticamente (volume montado)
-   Utilize `--build` apenas quando houver mudanças no Dockerfile
-   Logs da aplicação são gravados em `logs/`

---

## Endpoint da API

### **GET /api/cep/{cep}**

-   **Parâmetro**: `{cep}` – deve conter **8 dígitos numéricos**, sem traços, barras ou espaços
-   **Exemplo de requisição**:

```bash
GET http://localhost:8080/api/cep/01001000
```

---

### Exemplo de resposta JSON de sucesso

```json
{
    "success": true,
    "data": {
        "cep": "01001-000",
        "logradouro": "Praça da Sé",
        "complemento": "lado ímpar",
        "bairro": "Sé",
        "localidade": "São Paulo",
        "uf": "SP",
        "ibge": "3550308",
        "gia": "1004",
        "ddd": "11",
        "siafi": "7107"
    }
}
```

---

### Exemplo de resposta JSON de erro (CEP inválido)

```json
{
    "success": false,
    "error": {
        "message": "CEP inválido. Deve conter 8 dígitos numéricos, sem traços, espaços ou barras."
    }
}
```

-   **Sucesso** → 200 JSON
-   **CEP inválido** → 400 JSON
-   **CEP não encontrado** → 404 JSON
-   **Rota inexistente** → 404 JSON
-   **Serviço indisponível** → 503 JSON

---

## Logs

A aplicação utiliza o sistema de logs nativo do CakePHP.

-   Durante as requisições à API, eventos relevantes são registrados no arquivo `logs/api.log`.

-   Exemplo de log:

    -   2026-01-08 21:01:20 info: Consulta de CEP: 01001000

-   Os logs podem ser acompanhados em tempo real com:

```bash
docker compose exec app tail -f logs/api.log
```

---

## Testes Automatizados

Este projeto possui **testes automatizados de integração** para validar os principais cenários da API de consulta de CEP.

Os testes foram escritos utilizando **PHPUnit**, já integrado nativamente ao CakePHP.

### Cenários cobertos

Os testes validam os seguintes comportamentos da API:

-   Consulta de CEP válida retornando **200 OK**
-   CEP inválido (formato incorreto) retornando **400**
-   CEP não encontrado retornando **404**
-   Rota inexistente retornando **404**
-   Estrutura e conteúdo do JSON de resposta

> ⚠️ **Observação:**
> Não foram implementados mocks avançados para simular falha do serviço externo (ex: retorno **503 do ViaCEP**), pois isso exigiria refatoração com injeção de dependências, o que foge do escopo deste teste técnico.

> A estrutura atual permite fácil evolução para esse cenário, caso necessário.

---

### Executando os testes

Os testes podem ser executados **manualmente** via PHPUnit.

#### Executar testes dentro do container Docker

Com o projeto em execução:

```bash
docker compose exec app vendor/bin/phpunit
```

#### Executar testes localmente (sem Docker)

Caso tenha PHP e Composer instalados:

```bash
vendor/bin/phpunit
```

---

### Estrutura dos testes

Os testes de integração estão localizados em:

```text
tests/TestCase/Controller/
```

Eles utilizam o `IntegrationTestTrait` do CakePHP, que simula requisições HTTP (`GET`) diretamente na aplicação, **sem necessidade de subir o servidor web**.

---

## Decisões Técnicas

1. **Projeto CakePHP padrão**

    - Criei a estrutura padrão do CakePHP 5 para iniciar o projeto.

2. **Limpeza do arquivo de rotas**

    - Simplifiquei `routes.php` para facilitar manutenção e visualização das rotas.

3. **Desativação do DebugKit**

    - Para visualizar melhor as rotas e evitar HTML inesperado.

4. **Criação do controller via Bake**

    - `cake bake nome-controller --no-actions` cria controller limpo e pronto para adicionar lógica.

5. **Agrupamento das rotas /api usando scope**

    - Todas as rotas da API estão dentro de `Router::scope('/api')` para organização e escalabilidade.

6. **Separação da lógica de fetch em Service**

    - `ViacepService` cuida da chamada HTTP ao ViaCEP, conversão de JSON e tratamento de exceções.

7. **Controller com try/catch**

    - O controller captura exceções do service e retorna JSON padronizado.

8. **Controller não faz HTTP direto**

    - Mantém separação de responsabilidades, seguindo boas práticas de design.

9. **Validação de CEP no controller**

    - Verifica se o CEP possui **8 dígitos numéricos**, sem traços, espaços ou barras.

10. **Expressão regular no controller, não na rota**

    - Evita `MissingRouteException` com HTML, permitindo retornar JSON padronizado para CEP inválido.

11. **Logs da API separados por escopo**

    - Configuração de log dedicada no app.php para registrar eventos da API em logs/api.log, garantindo melhor organização e rastreabilidade das requisições.

12. **Remoção de testes padrão**

    - O projeto é uma API REST, então removi os testes voltados a páginas HTML e mantive apenas testes de integração dos endpoints.

13. **Testes Automatizados**

    - Foram implementados testes automatizados simples cobrindo as principais regras de negócio da API.

    - Optei por não adicionar complexidade extra, como injeção de dependências ou mocks avançados, por se tratar de um teste técnico e visando manter o código simples e objetivo.

---

## Fluxo da Requisição

Visualmente, o fluxo do CEP dentro da API é:

```

Controller (view)
│
├─> Validação do CEP (8 dígitos numéricos)
│
├─> ViacepService->fetch(cep)
│ │
│ ├─> Chamada HTTP ao ViaCEP
│ ├─> Conversão JSON para array PHP
│ └─> Tratamento de CEP não encontrado / serviço indisponível
│
└─> Retorno JSON padronizado ao usuário
├─> success: true (dados do CEP)
└─> success: false (erros)

```

---

## Melhorias Futuras

As melhorias abaixo foram mapeadas, mas **não implementadas propositalmente**, para manter o escopo do teste simples e objetivo.

### 1. Mockar o serviço externo (ViaCEP) nos testes

-   Atualmente, os testes de integração dependem do serviço real do ViaCEP
-   Não é possível simular cenários como:

    -   Timeout
    -   Serviço indisponível (503)
    -   Resposta inválida
    -   Lentidão

**Melhoria proposta:**

-   Injetar `ViacepService` no controller
-   Criar mocks/stubs nos testes
-   Simular falhas do serviço externo

---

### 2. Padronização de respostas da API

**Melhoria proposta:**

-   Criar uma classe utilitária, por exemplo:

    -   `ApiResponse::success()`
    -   `ApiResponse::error()`

**Benefícios:**

-   Menos duplicação de código
-   Respostas sempre no mesmo formato
-   Controller mais limpo

---

### 3. Rate Limit (proteção básica)

**Melhoria proposta:**

-   Limitar requisições por IP
-   Evitar abuso da API
-   Importante para APIs públicas

---

### 4. Cache de consultas de CEP

-   O ViaCEP possui dados estáveis
-   Mesmo CEPs são consultados com frequência

**Melhoria proposta:**

-   Cache por CEP (file, Redis ou memória)
-   Reduz chamadas externas
-   Melhora performance e escalabilidade

---

### 6. Versionamento da API

**Exemplo:**

```text
/api/v1/cep/{cep}
```

**Benefício:**

-   Permite evolução da API sem quebrar consumidores existentes

---
