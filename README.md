# Le site dont vous êtes le héros

A "choose your own adventure" game in French about the Second World War, made for history classes. The player follows a
teenager who is 16 in 1939, and makes their choices until 1945.

Play it at <https://heros-2ndegm-768ba16c9543.herokuapp.com/>.

Sébastien Le Bras had the idea and wrote the game booklet, Ghislaine Mesnil programmed the site, and Daniel Bellucci made
the videos. The site runs on PHP and PostgreSQL.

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

# Licence

Copyright (c) 2015-2026 Sébastien Le Bras and Ghislaine Mesnil. All rights reserved: you can read this code, but not reuse
it without their agreement. The pictures in `php/img/` belong to their respective owners. See [LICENSE](LICENSE).
