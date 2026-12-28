# CRUD de Alunos

Este projeto é um sistema simples de **cadastro de alunos** desenvolvido em **PHP**, **MySQL** e **HTML/CSS**.  
O objetivo é demonstrar um fluxo completo de CRUD (Create, Read, Update, Delete) com interface em estilo de dashboard.

---

## Funcionalidades

- **Listagem de alunos**  
  Exibe todos os alunos cadastrados com filtros de busca e ordenação.
- **Cadastro de novo aluno**  
  Formulário para inserir nome, matrícula e curso/turma.
- **Edição de aluno**  
  Permite atualizar os dados de um aluno existente.
- **Exclusão com confirmação**  
  Página dedicada para confirmar e excluir um aluno.
- **Interface padronizada**  
  Layout unificado com sidebar, topbar e cards, estilizado com `css/estilo.css`.

---

## Estrutura do projeto

```
crud/
│── index.php             # Página principal (lista de alunos)
│── adicionar_aluno.php   # Cadastro de novo aluno
│── editar_aluno.php      # Edição de aluno
│── excluir_aluno.php     # Confirmação e exclusão de aluno
│── banco_dados.php       # Conexão com o banco MySQL
│── css/
│   └── estilo.css        # Folha de estilos
```

---

## Requisitos

- **Servidor web** (ex.: Apache via XAMPP, WampServer, Laragon etc.)
- **PHP 7.4+**
- **MySQL 5.7+ ou MariaDB**

---

## Instalação

1. Copie a pasta `crud` para dentro de `htdocs` (XAMPP) ou `www` (WampServer).
2. Crie o banco de dados no MySQL:

   ```sql
   CREATE DATABASE crud2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   USE crud2;
   CREATE TABLE aluno (
     matricula VARCHAR(20) PRIMARY KEY,
     nome      VARCHAR(120) NOT NULL,
     curso     VARCHAR(120) NOT NULL
   );
   ```

3. Configure a conexão no arquivo `banco_dados.php`:

   ```php
   <?php
   $servername = "localhost";
   $username   = "root";
   $password   = "";
   $dbname     = "crud2";

   $conn = new mysqli($servername, $username, $password, $dbname);
   if ($conn->connect_error) {
       die("Falha na conexão: " . $conn->connect_error);
   }
   ?>
   ```

4. Acesse em:  
   `http://localhost/crud/index.php`

---

## Fluxo do sistema

- **index.php** → lista todos os alunos e permite buscar/ordenar.  
- **adicionar_aluno.php** → formulário para adicionar novo aluno.  
- **editar_aluno.php** → carrega dados de um aluno e permite edição.  
- **excluir_aluno.php** → mostra os dados do aluno e pede confirmação antes de excluir.  

Após cada operação, o usuário é redirecionado ao `index.php` com mensagem de sucesso ou erro.

---

## Próximos passos (opcional)

- Implementar paginação na listagem de alunos.  
- Criar sistema de login e permissões.  
- Adicionar status de “ativo/desativado” em vez de exclusão permanente.  
- Melhorar mensagens de feedback com sessões (flash messages).

---

### Continue na trilha

Este repositório faz parte da trilha **Desenvolvimento Web**. Próximo passo: [aula_model](https://github.com/rodrygofesantos/aula_model). Veja todas as trilhas no [perfil do Prof. Rodrigo Fernandes dos Santos](https://github.com/rodrygofesantos).
