# Jeel Tayibeen TV · public demo

Deployment files for the public demo of **[Jeel Tayibeen TV](https://github.com/jeeltayibeen/jeeltayibeen)**, a free and open-source CMS for a nostalgic Arabic TV website.

**Live demo:** https://jeeltayibeentv.web.app

The demo is a static showcase of the real CMS hosted on Firebase Hosting: its pages were exported from a running copy, and a small script answers in the browser what the PHP server normally answers (live position, schedules, video library). Any name and password are accepted (the "account" only lives in the browser) and the administration is disabled. Its media are streamed from the author's own server.

The `Dockerfile` (and `render.yaml`) build a complete, dynamic demo for any Docker host instead, with the free sample videos below: the image downloads the CMS from the main repository, adds these videos and creates a demo database (public access, administration closed).

## Sample videos

Short excerpts from open movies by the **Blender Foundation**, licensed under Creative Commons Attribution:

| Channel folder | Film | License |
|---|---|---|
| `spacetoon` | Big Buck Bunny (2008), © Blender Foundation · peach.blender.org | CC BY 3.0 |
| `mbc3` | Elephants Dream (2006), © Blender Foundation · orange.blender.org | CC BY 2.5 |
| `Arteenz` | Tears of Steel (2012), © Blender Foundation · mango.blender.org | CC BY 3.0 |
| `spacepower` | Sintel trailer (2010), © Blender Foundation · durian.blender.org; Big Buck Bunny trailer and excerpt | CC BY 3.0 |

The clips were cut and re-encoded (360p H.264/AAC). Channel names are only folder names used by the CMS.

## License

Deployment files: MIT. Videos: see the table above.
