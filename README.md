# 📌 Sistema de Avaliação de Dispositivos

Um sistema de avaliação simples para totens/tablets, onde usuários respondem notas (0–10) para cada pergunta e deixam um feedback final. Após o envio, a página reinicia automaticamente para permitir nova avaliação.

---

## 🧱 Tecnologias Utilizadas

### **Frontend**
- HTML5  
- CSS3  
- JavaScript (puro)

### **Backend**
- PHP  
- PostgreSQL

---

## 🚀 Funcionalidades Principais
- Carregamento automático de perguntas conforme o dispositivo.
- Feedback opcional após o questionário.
- Reinício automático após enviar respostas.
- Detecção de inatividade (evita travamento no totem).
- Redirecionamento automático para o dispositivo correto.
- Dashboard administrativa para:
  - Gerenciar perguntas  
  - Gerenciar dispositivos  
  - Vincular perguntas a dispositivos  
  - Ver avaliações  

---

## 📂 Como Rodar Localmente

### 1️⃣ **Criar o Banco no PostgreSQL**
Execute o arquivo:

```

sistema.sql

```

Ele cria todas as tabelas e inclui o usuário admin.

---

### 2️⃣ **Configurar Conexão**
Edite o arquivo:

```

src/config.php

````

E ajuste:

```php
$conn = pg_connect("host=localhost dbname=SEU_BANCO user=SEU_USUARIO password=SUA_SENHA");

// Credenciais do banco de dados
define('DB_HOST', 'localhost');
define('DB_PORT', 'SUAPORTA');
define('DB_NAME', 'SEU_BANCO');
define('DB_USER', 'SEU_USUARIO');
define('DB_PASS', 'SUA_SENHA');

````

---

### 3️⃣ **Iniciar o Servidor**

No terminal, dentro da pasta **public/**:

```bash
php -S localhost:8000
```

---

### 4️⃣ **Acessar o Sistema**

#### **Página de Avaliação (tablet/totem)**

```
http://localhost:8000/teste/public/index.html?device=1
```

#### **Dashboard Administrativa**

```
http://localhost:8000/teste/public/dashboard/dashboard.php
```

Login padrão:

```
admin
1234
```

---

## ⭐ Pontos Diferenciais do Projeto

* Interface totalmente adaptada para tablets.
* Reinício automático inteligente.
* Uso de chart.js para exibição do dashboard.
* Sistema robusto com PostgreSQL e prepared statements.
* Backend modularizado (APIs separadas).
* Funcionamento contínuo ideal para totens públicos.

---

