# local/

Docker del WordPress local. Se maneja desde la raíz con `./inv` (ver docs/ENTORNOS.md):

```
./inv up                    levantar (http://localhost:8080)
./inv import                cargar el .wpress más nuevo de esta carpeta
./inv sync staging local    bajar base y uploads de staging
./inv down | reset
```

- `wp-content/`: plugins, temas y uploads del local. No va al repo.
- El child theme se monta en vivo desde `theme/divi-child-inversa`.
- La contraseña de admin queda en `.credenciales-local`.
