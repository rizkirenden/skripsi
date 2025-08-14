1. Sesuaikan IP address pada Program NodeMcu, Laravel(MqttController), dan MQTTX, React
2. Pastikan Broker EMQX dinyalakan terlebih dahulu.

./emqx_folder/bin/emqx start

http://127.0.0.1:18083
default username is admin and the password is public

Setting Listeners
aktifkan port tcp, dan ws

Buat password di Authentication
Create Password. Jika ingin sesuai code, buat admin:admin


Serve Laravel:
php artisan serve --host=0.0.0.0 --port=8000

Run URL :
http://192.168.1.18:8000/admin/datasensor
