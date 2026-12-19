<!-- markdownlint-disable MD013 -->
# Console CLI

> [!TIP]
>
> the `db:new` command combines `db:create` and `db:init` actions.

```text
phpCompatInfo version 7.2.9 DB version 6.35.0

Usage:
  command [options] [arguments]

Options:
  -h, --help            Display help for the given command. When no command is given display help for the list command
      --silent          Do not output any message
  -q, --quiet           Only errors are displayed. All other output is suppressed
  -V, --version         Display this application version
      --ansi|--no-ansi  Force (or disable --no-ansi) ANSI output
  -n, --no-interaction  Do not ask any interactive question
      --profile         Display timing and memory usage information
      --progress        Show progress bar
      --output=OUTPUT   Affect output to produce results in different format [default: ["console"]] (multiple values allowed)
      --debug           Display debugging information
  -c, --config=CONFIG   Read configuration from PHP file
      --php=PHP         PHP feature version (format Major.Minor)
  -v|vv|vvv, --verbose  Increase the verbosity of messages: 1 for normal output, 2 for more verbose output and 3 for debug

Available commands:
  about         Display information about this application
  completion    Dump the shell completion script
  diagnose      Diagnoses the system to identify common errors
  doctor        Checks the current installation
  help          Display help for a command
  list          List commands
 analyser
  analyser:run  Analyse a data source to find out requirements
 db
  db:build      Build JSON definition file(s) for an extension
  db:create     Create the database schema
  db:init       Load JSON file(s) into database
  db:list       List all references supported in the Database
  db:new        Create the database schema and load its contents from JSON files
  db:polyfill   Add new Polyfill elements
  db:release    Add new release
  db:show       Show details of a reference supported in the Database
 rule
  rule:list     Display list of Compatibility Analyser rules supported
```
