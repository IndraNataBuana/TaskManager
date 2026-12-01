
FROM php:8.3-cli-alpine

WORKDIR /app

COPY --chown=www-data:www-data . .

# Membuat penyimpanan JSON dengan isi array kosong
RUN mkdir -p /app/storage \
    && printf '[]' > /app/storage/tasks.json \
    && chown -R www-data:www-data /app/storage \
    && chmod 775 /app/storage \
    && chmod 664 /app/storage/tasks.json

USER www-data

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "public/router.php"]
