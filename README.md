# Public Call Online Backend

## Requirements

Following requirements are necessary to setup this repository on any environment.
```
PHP  >= 8.2

Composer = 2

Node = 20
```

## Repo Setup

After cloning this repository create an empty database and run the following command

` cp .env.example .env `

Now add your `Mysql` and other configurations in .env

Now follow the following steps in the same order as they are written

```
composer install

npm install

npm install -g lint-staged

php artisan migrate --seed

```


## Working with this Repo
~ WIP ~

### API Collection
API collection is available on local and development mode on /docs/api route.

## GitHub Workflow ( Must be followed by anyone working on this repo)

~ WIP ~

After taking pull on server of CTI install composer using this command

`ea-php82 /opt/cpanel/composer/bin/composer install`
