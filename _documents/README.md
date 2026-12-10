# Zentask developer docs

Zentask is a small todo app. Todos live in **spaces**, and every space has its own prefix, so tasks get Jira-like keys such as `OMN-00001` or `CRV-00042`. This folder (`_documents/` in the repository) is the developer documentation. The app shows it at **/docs**, rendered by the API, so the docs and the code ship together.

## Start here

| Document | What is inside |
| --- | --- |
| [Development](development.md) | Run the stack in five minutes (Make or plain Docker + npm), everyday commands |
| [Architecture](architecture.md) | The big picture: containers, request flow, folders |
| [Backend](backend.md) | Symfony layers, conventions, how to add an endpoint |
| [Frontend](frontend.md) | React, RTK Query, Chakra UI components, routing |
| [API](api.md) | Where the OpenAPI schema is, error format, endpoint overview |
| [Todo keys](todo-keys.md) | How `OMN-00001` is allocated without sequences, and why it never repeats |
| [Security](security.md) | Cookie session, CSRF, user isolation, rate limits, headers |
| [Testing](testing.md) | PHPUnit, Jest, PHPStan, what is covered and how to run it |
| [Deployment](deployment.md) | CI, container images, the droplet with Caddy |
| [Decisions](decisions.md) | Choices made along the way, and why |

## API reference

- OpenAPI 3.1 schema: [`api/openapi/openapi.yaml`](/api/openapi.yaml) in the repository, served at `/api/openapi.yaml`
- Swagger UI: [`/api/docs`](/api/docs)

## Adding a document

Drop a Markdown file into `_documents/`. The file name becomes the URL (`my-topic.md` → `/docs/my-topic`) and the first `# Heading` becomes its title. Link other documents by their file name, e.g. `[keys](todo-keys.md)`. Raw HTML is escaped, so write plain Markdown (GitHub flavour: tables, task lists and fenced code all work).
