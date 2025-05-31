Build
```sh
podman build -t 2ndegm-app .
```

Run
```sh
podman run -d --rm -p 8080:80 localhost/2ndegm-app:latest
```