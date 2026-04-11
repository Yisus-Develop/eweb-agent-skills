---
name: wp-elite-plugin-standard
description: Standardizes WordPress plugins to the EWEB Elite standard. Use when the user asks to "standardize a plugin", "create an elite plugin", or "upgrade a plugin to elite standard" to apply the Pro Elements updater, clean development files, and inject compatibility metadata.
---
# WordPress Elite Plugin Standard

This skill standardizes a WordPress plugin to the "EWEB Elite" architecture. This ensures the plugin is production-ready, highly optimized, and features a robust, silent, auto-update mechanism powered by GitHub releases.

## Workflow

When asked to standardize a plugin or create a new one using this standard, perform the following steps strictly in order:

### 1. Information Gathering
If not already provided, ask the user for:
- The full name of the plugin (e.g., "EWEB - Flex Menu Pro").
- The GitHub repository owner and name (e.g., `Yisus-Develop/eweb-flex-menu-pro`).

### 2. Clean Development Overhead (Bloatware Removal)
Before standardizing the codebase, you MUST ensure it is production-ready.
- Search for and delete the `vendor` folder, `composer.json`, `composer.lock`, `phpcs.xml.dist`, and any internal `.git` sub-folders from the `src/` directory. 
- Use the `run_shell_command` tool to execute `rm -rf vendor composer.* phpcs.xml.dist` inside the plugin's source directory.

### 3. Inject the Elite Updater (Pro Elements Standard)
The plugin must use the robust GitHub updater mechanism that parses `readme.txt` and aligns with Pro Elements folder mapping logic.
- Read the template `assets/class-eweb-github-updater.php` included in this skill.
- Write this file into the plugin's `includes/` directory as `class-[plugin-slug]-github-updater.php`.
- Modify the class name and properties to match the new plugin's acronym and repository.

### 4. Standardize the Main Plugin File
The main plugin file must be updated to:
- Use PHP 8.1+ and WordPress 6.0+ metadata.
- Define standard constants for Path and URL (e.g., `[PREFIX]_PATH`, `[PREFIX]_URL`, `[PREFIX]_VERSION`).
- Instantiate the GitHub Updater class correctly.
- Ensure you don't overwrite existing core logic, just wrap it in the standard metadata, constants, and updater initialization.

### 5. Format the `readme.txt`
To avoid "Unknown Compatibility" errors in WordPress, the `readme.txt` must be perfectly formatted so the Updater can scrape it.
- Use `assets/readme.txt.tpl` as a base.
- Ensure `Requires at least: 6.0`, `Tested up to: 7.0`, and `Requires PHP: 8.1+` are present.
- Ensure the `== Description ==`, `== Installation ==`, and `== Changelog ==` sections exist.

### 6. Verification and Deployment
- Ensure no Linter errors exist if `PHPCS` is mentioned (but do not run `phpcbf` automatically unless allowed by the user).
- Inform the user that the standardization is complete and they can commit/push the release. Provide the `gh release create` command for them or run it if instructed.

### 7. Professionalism & Zero IA Footprint (Mandatory)
To maintain the agency's authority and ensure production-ready code, you MUST adhere to these documentation standards:
- **No Emojis:** Strictly prohibit the use of emojis (e.g., 🚀, ✨, 🤖) in PHP comments, `README.md`, `readme.txt`, or commit messages.
- **Corporate Tone:** Use professional, technical language. Replace informal or "hype" terms like "Elite", "Master", "Ultra", or "Crafted with love" with standard terminology: "Professional", "Core", "Advanced", or "Standardized".
- **Clean DocBlocks:** Follow standard WordPress PHP documentation (DocBlocks). Avoid conversational filler or comments that suggest AI generation.
- **No Internal Slang:** Ensure all internal comments are technical and concise, intended for human developers and high-end clients.

