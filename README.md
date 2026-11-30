# 📱 Aplicativo Mobile

## 📌 Sobre o projeto

Aplicativo mobile desenvolvido em React Native com o objetivo de consumir uma API REST para autenticação e gerenciamento de dados.

## 🎯 Objetivo (MVP)

* Realizar cadastro de usuários
* Autenticar usuário (login)
* Armazenar token localmente
* Consumir dados da API

## 🚀 Tecnologias utilizadas

* React Native
* Expo
* Axios
* AsyncStorage
* React Navigation

## 📲 Funcionalidades

* Tela de Login
* Tela de Cadastro
* Validação de usuário
* Consumo de API (GET, POST, PUT, DELETE)
* Persistência de dados com AsyncStorage

## ⚙️ Como executar o projeto

```bash
# Clonar repositório
git clone https://github.com/seu-usuario/app-mobile

# Acessar pasta
cd app-mobile

# Instalar dependências
npm install

# Iniciar projeto
npx expo start
```


## 🔌 Integração com API

O aplicativo mobile do Refeitório SESI se comunica com uma API REST desenvolvida em Laravel, responsável por receber as requisições, processar os dados e realizar a comunicação com o banco de dados.

A integração permite que o aplicativo realize cadastro, login e consulta de informações dos usuários. Para realizar essas operações, é utilizada a biblioteca Axios, que facilita o envio e recebimento de dados entre o aplicativo e o servidor.

### 🔗 Endpoints utilizados

| Método | Endpoint | Funcionalidade |
|---|---|---|
| POST | `/login` | Autenticação do usuário |
| POST | `/register` | Cadastro de novos usuários |
| GET | `/user` | Consulta dos dados do usuário autenticado |

### 🔐 Autenticação

Após realizar o login, o aplicativo recebe um token de autenticação da API. Esse token é armazenado localmente utilizando AsyncStorage e enviado nas requisições que necessitam de autenticação, permitindo o acesso às informações do usuário.

### 📡 Comunicação

As requisições são realizadas utilizando Axios, permitindo que o aplicativo envie dados para a API e receba respostas do servidor. A comunicação possibilita integrar as funcionalidades mobile com o sistema web do Refeitório SESI.

📬 **Documentação da API:** [Acessar documentação no Postman](https://davidchecchi010-6099520.postman.co/workspace/David's-Workspace~22abc4f9-3d30-4154-8809-343ff2f63c2c/request/58957670-a4410969-967d-4d9f-8827-7471effb433c?action=share&creator=58957670)


👉 Endpoints utilizados:

A API do sistema Refeitório SESI possui endpoints responsáveis pelo cadastro, autenticação e consulta de usuários.

Retorna as informações do usuário autenticado, utilizando o token de acesso.

📌 POST — Login

Responsável por autenticar o usuário, verificando suas credenciais e permitindo o acesso ao sistema.

📌 POST — Register

Responsável por receber os dados do usuário e realizar seu cadastro no banco de dados.

📌 GET — User

Responsável por retornar os dados do usuário autenticado, permitindo consultar suas informações por meio da API.

As requisições são realizadas utilizando Axios, e o token de autenticação é armazenado localmente por meio do AsyncStorage

📬 Documentação completa da API:
👉 [https://davidchecchi010-6099520.postman.co/workspace/David's-Workspace~22abc4f9-3d30-4154-8809-343ff2f63c2c/request/58957670-a4410969-967d-4d9f-8827-7471effb433c?action=share&creator=58957670]

## 📂 Estrutura do projeto


app-mobile/
│
├── src/
│   ├── components/
│   │   └── Componentes reutilizáveis
│   │
│   ├── screens/
│   │   ├── LoginScreen.js
│   │   ├── CadastroScreen.js
│   │   └── HomeScreen.js
│   │
│   ├── services/
│   │   └── api.js
│   │
│   ├── routes/
│   │   └── Rotas de navegação
│   │
│   └── storage/
│       └── Armazenamento local
│
├── App.js
├── package.json
└── README.md

## 📄 Documentação completa

* 📘 Documentação: [file:///C:/Users/46263492856/Downloads/Documento%20sem%20t%C3%ADtulo%20(6).pdf]
* 📬 API (Postman): [https://davidchecchi010-6099520.postman.co/workspace/David's-Workspace~22abc4f9-3d30-4154-8809-343ff2f63c2c/request/58957670-a4410969-967d-4d9f-8827-7471effb433c?action=share&creator=58957670]
* 🎨 Protótipo (Figma): [https://www.figma.com/files/team/1686354362136123843/recents-and-sharing/recently-viewed?fuid=1686354360662241216]
* 📊 Trello: [https://trello.com/b/b7YEBCvZ/copan]

## 👨‍💻 Autor

David Checchi