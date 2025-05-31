# Local

```sh
APP_NAME=heros-2ndegm
```

## Build
```sh
pack build $APP_NAME --docker-host=inherit
```

## Run
```sh
podman run -d --rm -p 8080:8080 --env PORT=8080  library/$APP_NAME:latest
```

# Heroku

## Release
```sh
podman tag library/$APP_NAME:latest registry.heroku.com/$APP_NAME/web
podman push registry.heroku.com/$APP_NAME/web
heroku container:release web --app $APP_NAME
```