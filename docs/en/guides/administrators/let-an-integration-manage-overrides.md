---
title: Let an integration manage overrides
summary: Give an external system a token to read and change overrides through web services.
order: 20
---

This page is for site administrators.

The account of the integration needs `webservice/rest:use`, access to the courses and the capability to manage overrides of each activity type it works with. See [Web services](page:reference/web-services).

1. In **Site administration > General > Advanced features**, turn **Enable web services** on.
2. In **Site administration > Server > Web services > Manage protocols**, enable **REST**.
3. In **Site administration > Server > Web services > External services**, add a service, enable it, limit it to authorised users and add the account.
4. In the **Functions** of the service, add the four `local_modoverrides` functions.

![The functions of an external service for overrides: the four functions of the plugin](asset:en/service-functions.png)

5. In **Site administration > Server > Web services > Manage tokens**, create a token. Choose the **User** (1) and the **Service** (2), then select **Save changes** (3).

![The Create token form with the user (1), the service (2) and Save changes (3)](asset:en/token.png)

1. The user of the integration (1).
2. The service you created (2).
3. Save the token (3).

Keep the token secret. Then follow [Manage overrides through web services](page:guides/developers/manage-overrides-through-web-services).
