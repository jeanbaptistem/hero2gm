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
git push heroku masterw
```