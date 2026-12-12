# socioledger-whatsapp-bot

# Note
- Use laravel version 12 and PHP version 8.5

# How to run
```bash
# clone repo
git clone https://github.com/Meet-Patel-306/socioledger-whatsapp-bot.git

cd socioldger-bot
```
## install package
```bash
composer install
npm i
cp .env.example .env
```

## set-up env. variables
```bash
AUTH_TOKEN=socioledger-auth-JWT-token
NGROK_TUNNLER_URL=https://tour-tunnler-url
SHOP_NAME=your-shop-name
# API key from Hypersender dashboard
HYPERSENDER_WHATSAPP_API_KEY=
# Instance ID from Hypersender dashboard
HYPERSENDER_WHATSAPP_INSTANCE_ID=
# Webhook route to receive incoming messages and status updates
HYPERSENDER_WHATSAPP_WEBHOOK_ROUTE=whatsapp/webhook
# Job class to handle incoming webhook requests
HYPERSENDER_WHATSAPP_WEBHOOK_JOB=App\Listeners\WhatsAppMessageListener
# The default queue for processing WhatsApp jobs
HYPERSENDER_WHATSAPP_QUEUE=default
```
## Run
```bash
php artisan serve
```
## Connect ngrok tunnler
```bash
ngrok http 8000 --url your-url
```

## How to get Socioledger JWT Auth token
- Login to socioledger platfrom
- press F12
- In Devtools go to network tab
- Find *auth* api req. and into that req. header find authorization Bearer
- Copy after part of Bearer. That is JWT token
