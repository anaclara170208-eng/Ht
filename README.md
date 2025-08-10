# Sistema de Turismo - Laravel + FilamentPHP

Sistema web completo para gerenciamento de passeios e hospedagem, desenvolvido em Laravel com painel administrativo FilamentPHP e integração com gateways PIX.

## 📋 Características Principais

### Área Pública (Cliente)
- ✅ Página inicial com design moderno e responsivo
- ✅ Sistema de busca por destino, data, preço e categoria
- ✅ Páginas de detalhes de pacotes, passeios e hospedagens
- ✅ Carrinho de compras com funcionalidades completas
- ✅ Checkout integrado com pagamento PIX
- ✅ Geração automática de QR Code e código copia e cola
- ✅ Confirmação automática de pagamentos
- ✅ Histórico de reservas do cliente
- ✅ Sistema de autenticação (login/cadastro)

### Painel Administrativo (FilamentPHP)
- ✅ Gerenciamento completo de hotéis e quartos
- ✅ Gerenciamento de passeios e pacotes turísticos
- ✅ Controle de reservas e pagamentos
- ✅ Configurações gerais do sistema
- ✅ Gerenciamento de usuários e permissões
- ✅ Dashboard com estatísticas

### Gateway de Pagamento PIX
- ✅ Integração com 3 gateways: DigitoPayTrait, BsPayTrait, PixupTrait
- ✅ Geração automática de QR Code PIX
- ✅ Código copia e cola para pagamento
- ✅ Webhooks para confirmação automática
- ✅ Atualização de status em tempo real

## 🛠️ Tecnologias Utilizadas

- **Backend**: Laravel 10.x + PHP 8.1+
- **Frontend**: TailwindCSS + Alpine.js
- **Painel Admin**: FilamentPHP v3
- **Banco de Dados**: MySQL
- **Autenticação**: Laravel Breeze
- **Pagamentos**: Integração PIX multi-gateway
- **Estilização**: TailwindCSS com design responsivo

## 📦 Instalação

### Pré-requisitos

- PHP 8.1 ou superior
- Composer
- Node.js e NPM
- MySQL
- Git

### Passo a Passo

1. **Clone o repositório**
```bash
git clone https://github.com/anaclara170208-eng/Ht.git
cd Ht
```

2. **Instale as dependências do PHP**
```bash
composer install
```

3. **Instale as dependências do Node.js**
```bash
npm install
```

4. **Configure o arquivo de ambiente**
```bash
cp .env.example .env
```

5. **Configure o banco de dados no arquivo .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=turismo_system
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. **Gere a chave da aplicação**
```bash
php artisan key:generate
```

7. **Crie o banco de dados**
```sql
CREATE DATABASE turismo_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

8. **Execute as migrations**
```bash
php artisan migrate
```

9. **Execute os seeders (dados de exemplo)**
```bash
php artisan db:seed
```

10. **Compile os assets**
```bash
npm run build
```

11. **Inicie o servidor de desenvolvimento**
```bash
php artisan serve
```

O sistema estará disponível em: `http://localhost:8000`

## 👤 Usuários de Teste

Após executar os seeders, você terá os seguintes usuários disponíveis:

### Administrador
- **Email**: admin@turismo.com
- **Senha**: admin123
- **Acesso**: Painel administrativo completo

### Gerente
- **Email**: gerente@turismo.com
- **Senha**: gerente123
- **Acesso**: Gerenciamento de reservas e relatórios

### Cliente
- **Email**: cliente@turismo.com
- **Senha**: cliente123
- **Acesso**: Área do cliente

## 🔧 Configuração dos Gateways PIX

### 1. DigitoPayTrait
Configure no painel administrativo ou diretamente na tabela `gateways`:

```php
'digitopay_uri' => 'https://api.digitopay.com.br/',
'digitopay_cliente_id' => 'seu_client_id',
'digitopay_cliente_secret' => 'seu_client_secret'
```

### 2. BsPayTrait
```php
'bspay_uri' => 'https://api.bspay.com.br/',
'bspay_token' => 'seu_token',
'bspay_secret' => 'seu_secret'
```

### 3. PixupTrait
```php
'pixup_uri' => 'https://api.pixup.com.br/',
'pixup_client_id' => 'seu_client_id',
'pixup_client_secret' => 'seu_client_secret'
```

## 📁 Estrutura do Projeto

```
turismo-system/
├── app/
│   ├── Http/Controllers/
│   │   ├── CartController.php          # Gerenciamento do carrinho
│   │   ├── HomeController.php          # Página inicial
│   │   └── PaymentController.php       # Processamento de pagamentos
│   ├── Models/                         # Models do sistema
│   ├── Services/
│   │   ├── CartService.php            # Lógica do carrinho
│   │   └── PaymentService.php         # Lógica de pagamentos
│   ├── Traits/Payment/                # Traits dos gateways PIX
│   │   ├── DigitoPayTrait.php
│   │   ├── BsPayTrait.php
│   │   └── PixupTrait.php
│   └── Filament/Resources/            # Recursos do painel admin
├── database/
│   ├── migrations/                    # Estrutura do banco
│   └── seeders/                       # Dados de exemplo
├── resources/
│   ├── views/
│   │   ├── cart/                      # Views do carrinho
│   │   ├── checkout/                  # Views de checkout
│   │   └── layouts/                   # Layouts base
│   └── css/                           # Estilos TailwindCSS
└── routes/
    └── web.php                        # Rotas da aplicação
```

## 🚀 Funcionalidades Implementadas

### Sistema de Carrinho
- Adicionar/remover itens
- Atualizar quantidades
- Cálculo automático de totais
- Persistência na sessão
- Conversão para reserva

### Sistema de Pagamento PIX
- Múltiplos gateways suportados
- Geração automática de QR Code
- Código copia e cola
- Verificação de status em tempo real
- Webhooks para confirmação automática

### Painel Administrativo
- CRUD completo para todas as entidades
- Upload de imagens
- Filtros e buscas avançadas
- Dashboard com estatísticas
- Gerenciamento de usuários

### Área Pública
- Design responsivo
- Formulário de busca
- Listagem de pacotes/hotéis
- Páginas de detalhes
- Sistema de autenticação

## 🔒 Segurança

- Validação de dados em todas as entradas
- Proteção CSRF em formulários
- Autenticação e autorização por roles
- Sanitização de uploads
- Logs de segurança

## 📱 Responsividade

O sistema foi desenvolvido com design mobile-first:
- Layout adaptável para todas as telas
- Menu mobile otimizado
- Formulários responsivos
- Imagens otimizadas

## 🧪 Testes

Para executar os testes:

```bash
php artisan test
```

## 📊 Banco de Dados

### Principais Tabelas

- `users` - Usuários do sistema
- `hotels` - Hotéis cadastrados
- `rooms` - Quartos dos hotéis
- `tours` - Passeios disponíveis
- `packages` - Pacotes turísticos
- `bookings` - Reservas dos clientes
- `payments` - Pagamentos realizados
- `gateways` - Configurações dos gateways

## 🔄 Webhooks

### URLs dos Webhooks

- **DigitoPayTrait**: `/webhook/digitopay`
- **BsPayTrait**: `/webhook/bspay`
- **PixupTrait**: `/webhook/pixup`

Configure essas URLs nos respectivos gateways para receber confirmações automáticas de pagamento.

## 🐛 Solução de Problemas

### Erro de Permissões
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Cache de Configuração
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Problemas com Assets
```bash
npm run build
php artisan storage:link
```

## 📞 Suporte

Para suporte técnico ou dúvidas sobre o sistema:

- **Email**: suporte@turismo.com
- **Documentação**: Consulte este README
- **Issues**: Abra uma issue no repositório GitHub

## 📄 Licença

Este projeto está licenciado sob a licença MIT. Veja o arquivo `LICENSE` para mais detalhes.

## 🤝 Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📈 Roadmap

### Próximas Funcionalidades
- [ ] Sistema de avaliações e comentários
- [ ] Integração com redes sociais
- [ ] Notificações push
- [ ] App mobile
- [ ] Sistema de cupons de desconto
- [ ] Relatórios avançados
- [ ] Integração com Google Maps
- [ ] Sistema de chat em tempo real

---

**Desenvolvido com ❤️ usando Laravel + FilamentPHP**

