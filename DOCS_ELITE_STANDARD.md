# EWEB Elite Plugin Standard (v1.0)

Este documento define los requisitos técnicos y de branding para que un plugin de WordPress sea distribuido bajo el sello **EWEB Elite**.

## 1. Arquitectura de Archivos (Surgical Cleanliness)
El directorio `src/` del plugin debe estar libre de herramientas de desarrollo.
- **PROHIBIDO:** Carpeta `vendor/`, archivos `composer.json`, `composer.lock`, `phpcs.xml.dist` o carpetas `.git` internas.
- **OBLIGATORIO:** Carpeta `assets/` con:
  - `banner-772x250.png` y `banner-1544x500.png`.
  - `icon-128x128.png` y `icon-256x256.png`.

## 2. Sistema de Actualizaciones (Silent Engine)
Se debe utilizar el `EWEB_GitHub_Updater` (Pro Elements Style).
- **Filtrado de Tags:** Solo se debe consultar el tag `latest` de la API de GitHub para evitar saturación de memoria.
- **Folder Mapping:** El actualizador debe renombrar automáticamente la carpeta del ZIP (ej: `eweb-flex-menu-pro-abc123`) a la carpeta oficial (`eweb-flex-menu-pro`) durante la instalación.
- **Inyección de Compatibilidad:** El objeto de actualización debe incluir los campos `tested`, `requires` y `requires_php` extraídos del `readme.txt` remoto.

## 3. Metadatos y Branding
- **Main File:** Debe declarar `Requires at least: 6.0` y `Requires PHP: 8.1+`.
- **readme.txt:** Debe seguir el formato estándar de WordPress.org para permitir el parseo de secciones (Description, Installation, Changelog).
- **Constants:** Uso de prefijos únicos (ej: `EFMP_`) para evitar conflictos con otros plugins de la agencia.

## 4. Workflow de Despliegue (Production-Ready)
1.  **Limpieza:** Ejecutar `rm -rf vendor composer.*` en la carpeta de distribución.
2.  **Version Bump:** Sincronizar versión en `readme.txt` y en el archivo PHP principal.
3.  **Git Tag:** Crear un tag en GitHub coincidente con la versión.
4.  **GitHub Release:** Crear una "Release" con el título "Version X.X.X" para que el actualizador la detecte.

## 5. Calidad Continua (Elite CI/CD)
Todo plugin debe integrar validación automática vía **GitHub Actions**.
- **Linting:** Revisión obligatoria de sintaxis PHP 8.1+ en cada push.
- **Estructura:** Verificación automática de la presencia de carpetas críticas (`src/`, `assets/`) y archivos de marca.
- **Fail-Safe:** No se permite el despliegue si el workflow de CI reporta errores.

---
*Documento generado por Gemini CLI - Vault Factory Standard.*
