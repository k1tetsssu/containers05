# IWNO5: Запуск сайта в контейнере

Cтудент: Maev Serghei

Группа: I2402

## Цель работы

Выполнив данную работу студент сможет подготовить образ контейнера для запуска веб-сайта на базе Apache HTTP Server + PHP (mod_php) + MariaDB.

## Задание

Создать Dockerfile для сборки образа контейнера, который будет содержать веб-сайт на базе Apache HTTP Server + PHP (mod_php) + MariaDB. База данных MariaDB должна храниться в монтируемом томе. Сервер должен быть доступен по порту 8000.

Установить сайт WordPress. Проверить работоспособность сайта.

## Ход работы

### 1. Сборка и запуск контейнера

Cоздаю начальный Dockerfile

```dockerfile
FROM debian:latest

RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server && \
    apt-get clean
```

Мы устанавливаем Apache, PHP и базу данных. Дальше собираем контейнер и запускаем его в интерактивном режиме

```bash
docker build -t apache2-php-mariadb .
```

```bash
docker run -ti --name apache2-php-mariadb apache2-php-mariadb bash
```

### 2. Копирование конфигурации

```bash
docker cp apache2-php-mariadb:/etc/apache2/sites-available/000-default.conf files/apache2/
docker cp apache2-php-mariadb:/etc/apache2/apache2.conf files/apache2/
docker cp apache2-php-mariadb:/etc/php/8.4/apache2/php.ini files/php/
docker cp apache2-php-mariadb:/etc/mysql/mariadb.conf.d/50-server.cnf files/mariadb/
```
Копируем файлы конфигурации в заданные папки и проверяем

```bash
ls files/apache2
ls files/php
ls files/mariadb
```
Все файлы на месте, можем остановить и удалить контейнер  

```bash
docker stop apache2-php-mariadb
docker rm apache2-php-mariadb
```

### 3. Настройка конфигурационных файлов 

В файле **000-default.conf** строку #ServerName www.example.com заменяю на ServerName localhost. В строке ServerAdmin поставил свой адреc и после DocumentRoot вставил DyrectoryIndex index.php index.html     

```conf
ServerName localhost
ServerAdmin sereja.maev05@gmail.com
DocumentRoot /var/www/html
DirectoryIndex index.php index.html
```

В файле **apache2.conf** в самый конец вставил 

```conf
ServerName localhost
```

В файле **php.ini** нахожу строку ;error_log = php_errors.log и заменил её на error_log = /var/log/php_errors.log.

Также настроил параметры следующим образомом

```
memory_limit = 128M
upload_max_filesize = 128M
post_max_size = 128M
max_execution_time = 120
```

В файле **50-server.conf** раскомментировал #log_error = /var/log/mysql/error.log

Создал папку supervisor и файл **supervisor.conf** со скриптом запуска.

### 4. Cоздание Dockerfile

После инструкции FROM добавил монтирование томов

```deckerfile
# mount volume for mysql data
VOLUME /var/lib/mysql

# mount volume for logs
VOLUME /var/log
```

В инструкции RUN добавил установку пакета supervisor

После инструкции RUN я добавил копирование и распаковку сайта WordPress

```
ADD https://wordpress.org/latest.tar.gz /var/www/html/
```

После копирования файлов WordPress добавил копирование конфигурационных файлов apache2, php, mariadb, а также скрипта запуска

```
COPY files/apache2/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY files/apache2/apache2.conf /etc/apache2/apache2.conf

COPY files/php/php.ini /etc/php/8.4/apache2/php.ini

COPY files/mariadb/50-server.cnf /etc/mysql/mariadb.conf.d/50-server.cnf

COPY files/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
```

Для функционирования mariadb создал папку /var/run/mysqld и установил права на неё

```
RUN mkdir /var/run/mysqld && chown mysql:mysql /var/run/mysqld
```

Также открыл 80 порт

```
EXPOSE 80
```

И добавил команду запуска supervisord

```
CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
```

Проверил наличие сайта WordPress в папке /var/www/html

```
root@ecf2d1d823a3:/# ls /var/www/html
index.html  latest.tar.gz
```

И изменения конфига Apache внутри контейнера

```bash
cat /etc/apache2/sites-available/000-default.conf
```

```bash
<VirtualHost *:80>

        ...

        #ServerName www.example.com

        ServerName localhost
        ServerAdmin sereja.maev05@gmail.com
        DocumentRoot /var/www/html
        DirectoryIndex index.php index.html

        # Available loglevels: trace8, ..., trace1, debug, info, notice, warn,

        ...
</VirtualHost>        
```

В конфиге **apache2.conf** тоже сохранились изминения.


### 5. Создание базы данных и пользователя 

```
mysql


CREATE DATABASE wordpress;
CREATE USER 'wordpress'@'localhost' IDENTIFIED BY 'wordpress';
GRANT ALL PRIVILEGES ON wordpress.* TO 'wordpress'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 6. Создание файла конфигурации WordPress

Открываю **http://localhost:8000/wordpress** и у меня не запускается сайт wordpress. Чтобы решить это проблему я поменял в Dockerfile

```
ADD https://wordpress.org/latest.tar.gz /var/www/html/
```

на, чтобы распокавать архив 

```
ADD https://wordpress.org/latest.tar.gz /tmp/latest.tar.gz
RUN tar -xzf /tmp/latest.tar.gz -C /var/www/html/ && rm /tmp/latest.tar.gz
```

```    
root@4227119db409:/# ls /var/www/html
wordpress
```

Теперь сайт wordpress запускается, ввожу даные и копираю содержимое конфигурации в **wp-config.php** 

Дальше я пересобираю образ, запускаю контейнер и проверяю wordpress

![img](img/image.png)

## Ответы на вопросы

### 1. Какие файлы конфигурации были изменены?

* 000-default.com - (ServerName, DirectoryIndex)
* apache2.conf - добавил параметр ServerName
* php.ini - настройка PHP
* 50-server.cnf - логирование ошибок
* supervisord.conf - запск apache и mariadb

### 2. За что отвечает инструкция DirectoryIndex в файле конфигурации apache2?

Определяет какой файл будет открываться по умалчанию

### 3. Зачем нужен файл wp-config.php?

Это файл кофгирации WordPress он содержит параметры подключения к базе данных (имя базы, пользователь, пороль и хост). Без него WordPress не  сможет работать, так как не будет знать где хранить данные

### 4. За что отвечает параметр post_max_size в файле конфигурации php?

Параметр отвечает за максимальный размер данных, которые можно отправить через POST-запрос

### 5. Укажите, на ваш взгляд, какие недостатки есть в созданном образе контейнера?

У нас большой размер образа, также нет распаковки WordPress и база создаётся вручную. 

## Выводы 

В ходе лаб. работы был создан образ контейнера для запуска веб-сайта на базе Apache HTTP Server + PHP (mod_php) + MariaDB. Были настроены конфигурационные файлы и обеспечен доступ к сайту через заданный порт.