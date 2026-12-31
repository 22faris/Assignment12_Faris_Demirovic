FROM php:8.3-cli
WORKDIR /app
COPY src/ src/
COPY public/ public/
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT:-8080} -t public"]
