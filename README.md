# Local

```sh
mise trust && mise install
mise exec -- composer install
mise run dev # http://localhost:8090
```

See [CLAUDE.md](CLAUDE.md) for the details.

## Build
```sh
pack build library/heros-2ndegm -B heroku/builder:24 --docker-host=inherit
```

## Run
```sh
podman run -d --rm -p 8080:8080 --env PORT=8080 library/heros-2ndegm
```

# Heroku

## Release
```sh
git push heroku master
```