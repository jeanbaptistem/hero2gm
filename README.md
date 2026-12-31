# Le site dont vous êtes le héros

A "choose your own adventure" game in French about the Second World War, made for history classes. The player follows a
teenager who is 16 in 1939, and makes their choices until 1945.

Play it at <https://hero2gm.alwaysdata.net/> or <https://heros-2ndegm-768ba16c9543.herokuapp.com/>. Each site has its own
players.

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
mise run build
```

## Run
```sh
podman run -d --rm -p 8080:8080 --env PORT=8080 localhost/heros-2ndegm
```

# Release

```sh
mise run deploy            # Heroku, then alwaysdata
git push heroku master     # Heroku only
mise run deploy:alwaysdata # alwaysdata only
```

# Licence

Copyright (c) 2015-2026 Sébastien Le Bras and Ghislaine Mesnil. All rights reserved: you can read this code, but not reuse
it without their agreement. The pictures in `php/img/` belong to their respective owners. See [LICENSE](LICENSE).
