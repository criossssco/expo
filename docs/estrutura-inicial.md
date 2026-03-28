# Expo Rio Preto 2026 - Estrutura inicial (Laravel + Livewire)

## Estrutura de pastas sugerida

```text
app/
  Http/
    Controllers/
  Livewire/
    VisitorGuide/
      MapView.php
      AlertsFeed.php
      EventsSchedule.php
  Models/
    Location.php
    Event.php
    Alert.php
  Services/
    Agriculture/
      AlertPublisher.php
  Support/
    Geo/
      DistanceCalculator.php

bootstrap/
config/
  expo.php

database/
  factories/
  migrations/
  seeders/

public/
resources/
  css/
    app.css
  js/
    app.js
  views/
    livewire/
      visitor-guide/
        map-view.blade.php
        alerts-feed.blade.php
        events-schedule.blade.php
    layouts/
      app.blade.php

routes/
  web.php
  api.php

tests/
  Feature/
    VisitorGuide/
  Unit/
```

## Observações

- Os componentes Livewire `MapView`, `AlertsFeed` e `EventsSchedule` organizam o guia do visitante em blocos independentes.
- `Services/Agriculture/AlertPublisher.php` centraliza a lógica de ingestão/publicação de alertas da Secretaria da Agricultura.
- `Support/Geo/DistanceCalculator.php` pode ser usado para filtros de proximidade no mapa GPS.
