# Feature 011 · Stop at the first failed prerequisite

The Windows owner observed a refused ZIP write in vendor/composer during the Pint download. Two later commands tried to bootstrap without vendor/autoload.php. The specific cause of the Windows denial is unknown. A local read-only staging fixture can test the same failure class.

- **I1** Running the check before installation must not require the Laravel autoloader. Identify the CLI PHP, extensions, configuration file and failed write location. Probe with a unique temporary file.
- **I2** A missing prerequisite or denied write must end the current command with a nonzero exit before invoking Artisan. Keep existing data untouched. Do not suggest elevation or disabling security.
- **I3** Provide a minimal run and a full test mode. Neither should need a code formatter, Docker helper or interactive REPL. Keep the installed framework and test versions stable.
- **I4** On a clean extract run setup twice. The key, member count and financial totals remain unchanged. A repeat run of the demo must not silently remove existing development dependencies.
- **I5** Try both the minimum PHP minor and the primary runtime when possible. Record the actual host operating system and avoid inferring Windows success from another platform.

Implementation sequence: reproduce on an isolated copy, narrow the locked package set, introduce a dependency-free CLI check, then run the package from a path with spaces. The new installer has no authority to reset a DB or fix Windows file permissions.
