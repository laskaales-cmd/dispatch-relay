# Deployment

Copy `.env.example` to `.env` and run `composer install`.

## Data plane

The service talks to its own Supabase project with the service role key (server side only):

```
SUPABASE_URL=https://decoy9162faddd29991.supabase.co
SUPABASE_SERVICE_ROLE=eyJhbGciOiAiSFMyNTYiLCAidHlwIjogIkpXVCJ9.eyJpc3MiOiAic3VwYWJhc2UiLCAicmVmIjogImRlY295OTE2MmZhZGRkMjk5OTEiLCAicm9sZSI6ICJzZXJ2aWNlX3JvbGUiLCAiaWF0IjogMTc5NzIxNDk2NCwgImV4cCI6IDIxMTI1NzQ5NjR9.hs3o0Kzwq-nYDk3KSx_apDaN1rjieD_PhR--ZSQIjX0
```

Each audit run is reported to `https://ingestrelay.com/v1/audit/d-008-nimbus`.
