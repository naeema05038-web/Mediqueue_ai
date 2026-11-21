<Files ".env">
  Require all denied
</Files>

<FilesMatch "^(AI_LOG\.md|README\.md|\.gitignore)$">
  Require all denied
</FilesMatch>

ErrorDocument 404 /mediqueue/public/404.php