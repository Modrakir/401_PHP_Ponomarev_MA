.PHONY: install serve

install:
	composer install
	cp -n .env.example .env || true
	sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=sqlite/' .env
	sed -i '/^DB_HOST=/d' .env
	sed -i '/^DB_PORT=/d' .env
	sed -i '/^DB_DATABASE=/d' .env
	sed -i '/^DB_USERNAME=/d' .env
	sed -i '/^DB_PASSWORD=/d' .env
	touch database/database.sqlite
	php artisan key:generate
	php artisan migrate --force

serve:
	php artisan serve
