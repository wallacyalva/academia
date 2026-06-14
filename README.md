# 🏋️‍♂️ API REST - Sistema de Gerenciamento de Academia (M3)

Este projeto é uma API RESTful desenvolvida em Laravel para o gerenciamento de rotinas de treinamento físico. O sistema foi projetado com um banco de dados relacional altamente normalizado, separando o catálogo teórico de exercícios da execução prática dos alunos, garantindo integridade referencial e escalabilidade.

---

## 🛠️ Requisitos do Sistema

Para rodar este projeto, você precisará ter instalado em sua máquina:
* **PHP 8.2+** (Recomendado via XAMPP)
* **Composer** (Gerenciador de dependências do PHP)
* **MySQL** (Servidor de banco de dados, embutido no XAMPP)
* **Git**

---

## 🚀 Passo a Passo de Instalação e Configuração

**1. Clone o repositório e acesse a pasta**
```bash
git clone <url-do-seu-repositorio>
cd academia
```

**2. Instale as dependências do framework**
```bash
composer install
```

**3. Configure o Ambiente (.env)**
Copie o arquivo de exemplo para criar o seu arquivo de configuração local:
```bash
cp .env.example .env
```
Abra o arquivo `.env` gerado e configure a conexão com o banco de dados (ajuste a senha se o seu root não for vazio):
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=academia_db
DB_USERNAME=root
DB_PASSWORD=
```
*Dica para ambiente de desenvolvimento:* Altere `APP_DEBUG=true` no seu arquivo `.env` para visualizar mensagens de erro detalhadas diretamente nas respostas da API em caso de falha.

**4. Crie as Chaves de Segurança (Criptografia e JWT)**
O Laravel e o sistema de autenticação JWT exigem chaves secretas para gerar tokens. Rode os comandos abaixo:
```bash
php artisan key:generate
php artisan jwt:secret
```
Limpe o cache para garantir que as chaves foram carregadas:
```bash
php artisan config:clear
php artisan cache:clear
```

**5. Crie o Banco de Dados no MySQL**
Abra o seu gerenciador de banco de dados (ex: MySQL Workbench ou phpMyAdmin) e execute:
```sql
CREATE SCHEMA academia_db;
```

**6. Rode as Migrations e os Seeders**
Este comando cria todas as tabelas na ordem correta e popula o banco com os dados iniciais (Catálogo de músculos, máquinas, movimentos e um Treino ABC completo de teste):
```bash
php artisan migrate:fresh --seed
```

**7. Inicie o Servidor**
```bash
php artisan serve
```
A API estará rodando em `http://127.0.0.1:8000`. Utilize o **Postman** ou **Insomnia** para testar as rotas (Lembre-se de usar o Header `Accept: application/json` nas suas requisições).

---

## 🧠 Entendendo a Arquitetura (O Caminho do Dado)

Para facilitar a compreensão do código, abaixo explicamos o fluxo de vida de uma requisição e como o sistema foi estruturado, desde o banco de dados até a resposta ao cliente.

### 1. Banco de Dados e Migrations (A Base)
As migrations são os arquivos responsáveis por gerar o código SQL (`CREATE TABLE`) de forma automatizada. A ordem de execução é estritamente top-down para respeitar as chaves estrangeiras (`FOREIGN KEY`):
1. `users`: Tabela pai (alunos).
2. `muscles` & `machines`: Catálogos sem dependências.
3. `movements`: Une músculos e máquinas (O exercício teórico).
4. `workouts`: A ficha de treino global do usuário.
5. `workout_days`: Os dias/divisões dessa ficha (Treino A, B, C).
6. `exercises`: A tabela final, que une o movimento teórico ao dia de treino, adicionando as variáveis do usuário (Séries, Repetições, Carga).

### 2. Seeders (População Inicial)
Os seeders inserem dados via `INSERT INTO` automaticamente. O principal destaque é o `WorkoutTemplateSeeder`, que cria programaticamente um usuário de teste e vincula a ele uma ficha completa de "Hipertrofia" dividida em Treino A, B e C, pronta para consumo imediato pela API.

### 3. Rotas (`routes/api.php`)
O arquivo de rotas define os endpoints do sistema. Todas as rotas de treino e exercícios estão protegidas pelo middleware `auth:api`, o que significa que o sistema obriga o envio de um **Bearer Token JWT** no cabeçalho da requisição. Sem o token, a requisição é barrada com um erro `401 Unauthorized`.

### 4. Form Requests (O Porteiro da API)
Antes que os dados cheguem à lógica de negócio, eles passam pelas classes de *Request* (ex: `WorkoutDayStoreRequest`). 
* Sua função: Validar tipos de dados, tamanhos e verificar se as chaves estrangeiras existem no banco (regra `exists:tabela,id`).
* Se o usuário esquecer a "carga" num exercício, o Request barra a requisição e devolve um JSON automático explicando o erro (Status `422 Unprocessable Entity`), poupando processamento do servidor.

### 5. Controllers e ORM (O Cérebro)
Se os dados passarem pelo Request, eles chegam aos Controllers (ex: `ExerciseController`). É aqui que a mágica relacional acontece usando o Eloquent ORM.

**Segurança Multi-Tenant (Isolamento de Dados):**
O sistema nunca faz um simples `SELECT * FROM exercises`. Para garantir que um aluno não veja o treino do outro, utilizamos consultas com subqueries através da função `whereHas`. 
Exemplo do SQL eficiente gerado pelo sistema ao buscar os exercícios:
```sql
SELECT * FROM `exercises` 
WHERE EXISTS (
    SELECT * FROM `workout_days` 
    INNER JOIN `workouts` ON `workout_days`.`workout_id` = `workouts`.`id`
    WHERE `exercises`.`workout_day_id` = `workout_days`.`id` 
    AND `workouts`.`user_id` = ? -- Validação de segurança do Usuário Logado!
)
```

Em vez de pesados `JOINs` manuais, utilizamos **Eager Loading** (`with()`). O Laravel executa consultas isoladas e rápidas para montar uma árvore JSON perfeitamente aninhada, entregando o `Workout` que contém os `WorkoutDays`, que por sua vez contêm os `Exercises` e seus respectivos `Movements` teóricos.
