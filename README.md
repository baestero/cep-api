# API CEP – CakePHP 5

## Descrição

API simples para consulta de CEPs utilizando o serviço público [ViaCEP](https://viacep.com.br/).

-   Endpoint: **GET** `/api/cep/{cep}`
-   Retorna informações de endereço em **JSON padronizado**
-   Trata erros de CEP inválido, não encontrado, método errado e indisponibilidade do serviço externo

---

## Instalação

1. **Criar projeto CakePHP via Composer**

```bash
composer create-project cakephp/app nome-do-projeto
cd nome-do-projeto
```

2. **Instalar dependências**

```bash
composer install
```

3. **Configurar servidor embutido do CakePHP** (opcional para testes rápidos)

```bash
bin/cake server
```

O servidor rodará em `http://localhost:8765`

---

## Desativar DebugKit

Para desativar o DebugKit (facilita visualização das rotas e testes da API):

1. Abra o arquivo `config/bootstrap.php` ou `config/plugins.php`
2. Comente ou remova a linha do DebugKit:

```php
// Plugin::load('DebugKit'); // desativado para teste
```

3. Limpe cache e verifique rotas:

```bash
bin/cake routes
```

---

## Endpoint da API

### **GET /api/cep/{cep}**

-   **Parâmetro**: `{cep}` – deve conter **8 dígitos numéricos, sem traços, barras ou espaços**
-   **Exemplo de requisição**:

```bash
GET http://localhost:8765/api/cep/01001000
```

-   **Exemplo de resposta JSON de sucesso**:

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

-   **Exemplo de resposta JSON de erro (CEP inválido)**:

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
-   **Rota não encontrada** → 404 JSON
-   **Serviço indisponível** → 503 JSON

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

---

## Fluxo da Requisição

Visualmente, o fluxo do CEP dentro da API é:

```
Controller (view)
      │
      ├─> Validação do CEP (8 dígitos numéricos)
      │
      ├─> ViacepService->fetch(cep)
      │       │
      │       ├─> Chamada HTTP ao ViaCEP
      │       ├─> Conversão JSON para array PHP
      │       └─> Tratamento de CEP não encontrado / serviço indisponível
      │
      └─> Retorno JSON padronizado ao usuário
              ├─> success: true (dados do CEP)
              └─> success: false (erros)
```

---
