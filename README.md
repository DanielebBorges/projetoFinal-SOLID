# CRUD SOLID LSP Demo

Aplicação didática em PHP 8 que gerencia passagens de pedágio. O projeto demonstra a separação em camadas (Domain, Application, Infra e camada pública) com foco nos princípios SOLID: **LSP** (políticas de cálculo de pedágio intercambiáveis), **SRP** (cada classe com responsabilidade única) e **OCP** (novos tipos de veículo entram por novas políticas sem alterar código existente). Os dados são persistidos em um banco SQLite local.

## Requisitos

- PHP 8.0 ou superior com extensão `pdo_sqlite` habilitada
- Composer (para autoload e scripts)
- SQLite 3 (já embutido na maioria das instalações PHP)
- Servidor embutido do PHP ou qualquer servidor web apontando para `public/`

## Estrutura

```
├─ composer.json          # Configura autoload PSR-4 e scripts auxiliares
├─ public/                # Camada de apresentação acessada pelo navegador
│  ├─ index.php           # Lista passagens e mostra ações CRUD
│  ├─ create.php          # Formulário de criação
│  ├─ edit.php            # Formulário de edição
│  ├─ store.php           # Endpoint de gravação
│  ├─ update.php          # Endpoint de atualização
│  └─ delete.php          # Endpoint de exclusão
├─ src/
│  ├─ Domain/             # Entidades, contratos, validador e políticas
│  │  ├─ Passage.php
│  │  ├─ PassageRepository.php
│  │  ├─ PassageValidator.php
│  │  ├─ TollPolicy.php
│  │  ├─ TollCalculator.php
│  │  └─ Policies/        # Estratégias que implementam TollPolicy (LSP/OCP)
│  ├─ Application/
│  │  └─ PassageService.php   # Orquestra regras de negócio
│  └─ Infra/
│     └─ SqlitePassageRepository.php   # Implementação concreta (PDO + SQLite)
├─ storage/
│  ├─ database.sqlite     # Banco SQLite usado pela aplicação
│  └─ migrate.php         # Script de criação da tabela
└─ vendor/
   └─ autoload.php        # Autoloader simples gerado pelo Composer
```

## Decisões de Design

### SOLID aplicado

### *S – Single Responsibility (SRP)*
Cada classe tem apenas uma responsabilidade:
- PassageService cuida só da criação das passagens.
- TollCalculator só faz o cálculo da tarifa.
- Cada Policy calcula o valor de um tipo de veículo específico.

Isso deixa o código organizado e fácil de manter.

---

### *O – Open/Closed (OCP)*
O sistema pode ser *expandido sem alterar o que já existe*.  
Para adicionar um novo tipo de veículo, basta criar uma nova Policy.  
Nenhuma outra classe precisa ser modificada.

---

### *L – Liskov Substitution (LSP)*
Todas as políticas usam a mesma interface TollPolicy.  
Por causa disso, qualquer política pode ser trocada por outra sem quebrar o código.

---

### *I – Interface Segregation (ISP)*
A interface tem apenas o método calculate(), que é o que realmente importa.  
Assim, cada classe implementa só o que precisa, sem métodos extras.

---

### *D – Dependency Inversion (DIP)*
As classes mais importantes dependem de *interfaces*, não de implementações concretas.  
Isso facilita testes, trocas de implementação e deixa tudo mais flexível.


## Passo a passo para rodar localmente

1 - Clone ou copie o projeto para a pasta htdocs

2 -  Acesse o terminal e vá até a pasta do projeto:

cd C:\xampp\htdocs\products-srp-demo

3 - Instale o autoload do Composer:

composer dump-autoload

4 - Inicie o Apache pelo painel do XAMPP.

5 - Acesse o sistema pelo navegador:

http://localhost/solid-lsp-excercise-main/public/

---
## Desenvolvido por:
| Alunos | RA | Turma|
| -------- | ----- | ----------- |
|Barbara Luani Rebechi Santana|1987862|Turma C|
|Daniele Barbosa Borges|1989236|Turma C |
|Vinicius Miguel de Oliveira Garcia|2002638|Turma C |