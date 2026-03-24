<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Laravel API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.9.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.9.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-endpoints" class="tocify-header">
                <li class="tocify-item level-1" data-unique="endpoints">
                    <a href="#endpoints">Endpoints</a>
                </li>
                                    <ul id="tocify-subheader-endpoints" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="endpoints-GETapi-user">
                                <a href="#endpoints-GETapi-user">GET api/user</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-employes">
                                <a href="#endpoints-GETapi-employes">GET api/employes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-employes">
                                <a href="#endpoints-POSTapi-employes">POST api/employes</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-employes--id-">
                                <a href="#endpoints-GETapi-employes--id-">GET api/employes/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-employes--id-">
                                <a href="#endpoints-DELETEapi-employes--id-">DELETE api/employes/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-voitures">
                                <a href="#endpoints-GETapi-voitures">GET api/voitures</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-POSTapi-voitures">
                                <a href="#endpoints-POSTapi-voitures">POST api/voitures</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-GETapi-voitures--id-">
                                <a href="#endpoints-GETapi-voitures--id-">GET api/voitures/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-PUTapi-voitures--id-">
                                <a href="#endpoints-PUTapi-voitures--id-">PUT api/voitures/{id}</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="endpoints-DELETEapi-voitures--id-">
                                <a href="#endpoints-DELETEapi-voitures--id-">DELETE api/voitures/{id}</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: March 24, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="endpoints">Endpoints</h1>

    

                                <h2 id="endpoints-GETapi-user">GET api/user</h2>

<p>
</p>



<span id="example-requests-GETapi-user">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/user" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/user"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-user">
            <blockquote>
            <p>Example response (401):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-user" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-user"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-user"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-user" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-user">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-user" data-method="GET"
      data-path="api/user"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-user', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-user"
                    onclick="tryItOut('GETapi-user');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-user"
                    onclick="cancelTryOut('GETapi-user');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-user"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/user</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-user"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-GETapi-employes">GET api/employes</h2>

<p>
</p>



<span id="example-requests-GETapi-employes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/employes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/employes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-employes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;nom&quot;: &quot;Bradtke&quot;,
        &quot;prenom&quot;: &quot;Velda&quot;,
        &quot;email&quot;: &quot;carleton72@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;nom&quot;: &quot;Quigley&quot;,
        &quot;prenom&quot;: &quot;Alford&quot;,
        &quot;email&quot;: &quot;jayden26@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;nom&quot;: &quot;Altenwerth&quot;,
        &quot;prenom&quot;: &quot;Hettie&quot;,
        &quot;email&quot;: &quot;river.kling@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;nom&quot;: &quot;Rau&quot;,
        &quot;prenom&quot;: &quot;Andreanne&quot;,
        &quot;email&quot;: &quot;vwest@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;nom&quot;: &quot;Buckridge&quot;,
        &quot;prenom&quot;: &quot;Kamren&quot;,
        &quot;email&quot;: &quot;glemke@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;nom&quot;: &quot;Gottlieb&quot;,
        &quot;prenom&quot;: &quot;Macy&quot;,
        &quot;email&quot;: &quot;blake.russel@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;nom&quot;: &quot;Krajcik&quot;,
        &quot;prenom&quot;: &quot;Jaime&quot;,
        &quot;email&quot;: &quot;mueller.estevan@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;nom&quot;: &quot;Medhurst&quot;,
        &quot;prenom&quot;: &quot;Carlo&quot;,
        &quot;email&quot;: &quot;martina05@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 9,
        &quot;nom&quot;: &quot;Kutch&quot;,
        &quot;prenom&quot;: &quot;Bud&quot;,
        &quot;email&quot;: &quot;michale.jaskolski@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 10,
        &quot;nom&quot;: &quot;Larkin&quot;,
        &quot;prenom&quot;: &quot;Kennith&quot;,
        &quot;email&quot;: &quot;bradly53@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 11,
        &quot;nom&quot;: &quot;Osinski&quot;,
        &quot;prenom&quot;: &quot;Claudia&quot;,
        &quot;email&quot;: &quot;helena.lesch@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 12,
        &quot;nom&quot;: &quot;Wyman&quot;,
        &quot;prenom&quot;: &quot;Carolanne&quot;,
        &quot;email&quot;: &quot;jordan93@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 13,
        &quot;nom&quot;: &quot;Schmidt&quot;,
        &quot;prenom&quot;: &quot;Kolby&quot;,
        &quot;email&quot;: &quot;raphaelle29@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 14,
        &quot;nom&quot;: &quot;Keebler&quot;,
        &quot;prenom&quot;: &quot;Maximo&quot;,
        &quot;email&quot;: &quot;issac53@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 15,
        &quot;nom&quot;: &quot;Glover&quot;,
        &quot;prenom&quot;: &quot;Kamren&quot;,
        &quot;email&quot;: &quot;karlie.pagac@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 16,
        &quot;nom&quot;: &quot;Bernier&quot;,
        &quot;prenom&quot;: &quot;Caroline&quot;,
        &quot;email&quot;: &quot;demarcus.lakin@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 17,
        &quot;nom&quot;: &quot;Johnson&quot;,
        &quot;prenom&quot;: &quot;Lysanne&quot;,
        &quot;email&quot;: &quot;kaitlin71@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 18,
        &quot;nom&quot;: &quot;Ankunding&quot;,
        &quot;prenom&quot;: &quot;Maximilian&quot;,
        &quot;email&quot;: &quot;homenick.otha@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 19,
        &quot;nom&quot;: &quot;Schmitt&quot;,
        &quot;prenom&quot;: &quot;Stanley&quot;,
        &quot;email&quot;: &quot;crunolfsdottir@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 20,
        &quot;nom&quot;: &quot;Thiel&quot;,
        &quot;prenom&quot;: &quot;Ryder&quot;,
        &quot;email&quot;: &quot;mebert@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 21,
        &quot;nom&quot;: &quot;Bartell&quot;,
        &quot;prenom&quot;: &quot;Ryann&quot;,
        &quot;email&quot;: &quot;mariela49@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 22,
        &quot;nom&quot;: &quot;Waelchi&quot;,
        &quot;prenom&quot;: &quot;Rafael&quot;,
        &quot;email&quot;: &quot;bosco.leatha@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 23,
        &quot;nom&quot;: &quot;Mohr&quot;,
        &quot;prenom&quot;: &quot;Kelley&quot;,
        &quot;email&quot;: &quot;hlind@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 24,
        &quot;nom&quot;: &quot;McDermott&quot;,
        &quot;prenom&quot;: &quot;Forrest&quot;,
        &quot;email&quot;: &quot;volkman.claire@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 25,
        &quot;nom&quot;: &quot;Treutel&quot;,
        &quot;prenom&quot;: &quot;Caesar&quot;,
        &quot;email&quot;: &quot;rosalee62@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 26,
        &quot;nom&quot;: &quot;Paucek&quot;,
        &quot;prenom&quot;: &quot;Rosella&quot;,
        &quot;email&quot;: &quot;uschinner@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 27,
        &quot;nom&quot;: &quot;Mayer&quot;,
        &quot;prenom&quot;: &quot;Mikel&quot;,
        &quot;email&quot;: &quot;tconnelly@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 28,
        &quot;nom&quot;: &quot;Berge&quot;,
        &quot;prenom&quot;: &quot;Alvena&quot;,
        &quot;email&quot;: &quot;joaquin47@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 29,
        &quot;nom&quot;: &quot;Turcotte&quot;,
        &quot;prenom&quot;: &quot;Ottilie&quot;,
        &quot;email&quot;: &quot;ledner.cody@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 30,
        &quot;nom&quot;: &quot;Jenkins&quot;,
        &quot;prenom&quot;: &quot;Teresa&quot;,
        &quot;email&quot;: &quot;wilfred38@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 31,
        &quot;nom&quot;: &quot;Russel&quot;,
        &quot;prenom&quot;: &quot;Yvonne&quot;,
        &quot;email&quot;: &quot;jordane05@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 32,
        &quot;nom&quot;: &quot;Dach&quot;,
        &quot;prenom&quot;: &quot;Broderick&quot;,
        &quot;email&quot;: &quot;fisher.leo@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 33,
        &quot;nom&quot;: &quot;Runolfsdottir&quot;,
        &quot;prenom&quot;: &quot;Gregoria&quot;,
        &quot;email&quot;: &quot;darrel40@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 34,
        &quot;nom&quot;: &quot;Lindgren&quot;,
        &quot;prenom&quot;: &quot;Rosemarie&quot;,
        &quot;email&quot;: &quot;mallory51@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 35,
        &quot;nom&quot;: &quot;McLaughlin&quot;,
        &quot;prenom&quot;: &quot;Eugenia&quot;,
        &quot;email&quot;: &quot;ardella.ledner@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 36,
        &quot;nom&quot;: &quot;Beier&quot;,
        &quot;prenom&quot;: &quot;Eugene&quot;,
        &quot;email&quot;: &quot;krajcik.irving@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 37,
        &quot;nom&quot;: &quot;Klocko&quot;,
        &quot;prenom&quot;: &quot;Joanie&quot;,
        &quot;email&quot;: &quot;cristian22@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 38,
        &quot;nom&quot;: &quot;Ankunding&quot;,
        &quot;prenom&quot;: &quot;Jarvis&quot;,
        &quot;email&quot;: &quot;olga46@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 39,
        &quot;nom&quot;: &quot;Boehm&quot;,
        &quot;prenom&quot;: &quot;Kamille&quot;,
        &quot;email&quot;: &quot;anabel13@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 40,
        &quot;nom&quot;: &quot;Flatley&quot;,
        &quot;prenom&quot;: &quot;Alden&quot;,
        &quot;email&quot;: &quot;xrunolfsson@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 41,
        &quot;nom&quot;: &quot;Reichel&quot;,
        &quot;prenom&quot;: &quot;Laurianne&quot;,
        &quot;email&quot;: &quot;hjohnston@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 42,
        &quot;nom&quot;: &quot;Bruen&quot;,
        &quot;prenom&quot;: &quot;Belle&quot;,
        &quot;email&quot;: &quot;bettie17@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 43,
        &quot;nom&quot;: &quot;Gerlach&quot;,
        &quot;prenom&quot;: &quot;Lysanne&quot;,
        &quot;email&quot;: &quot;joanny25@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 44,
        &quot;nom&quot;: &quot;Wyman&quot;,
        &quot;prenom&quot;: &quot;Caesar&quot;,
        &quot;email&quot;: &quot;dakota.purdy@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 45,
        &quot;nom&quot;: &quot;Funk&quot;,
        &quot;prenom&quot;: &quot;Emelie&quot;,
        &quot;email&quot;: &quot;qrunolfsson@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 46,
        &quot;nom&quot;: &quot;Altenwerth&quot;,
        &quot;prenom&quot;: &quot;Chandler&quot;,
        &quot;email&quot;: &quot;balistreri.eudora@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 47,
        &quot;nom&quot;: &quot;Bechtelar&quot;,
        &quot;prenom&quot;: &quot;Frieda&quot;,
        &quot;email&quot;: &quot;myrtie.sauer@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 48,
        &quot;nom&quot;: &quot;Hettinger&quot;,
        &quot;prenom&quot;: &quot;Felicita&quot;,
        &quot;email&quot;: &quot;cheyanne42@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 49,
        &quot;nom&quot;: &quot;Daugherty&quot;,
        &quot;prenom&quot;: &quot;Jordon&quot;,
        &quot;email&quot;: &quot;lonzo.johns@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 50,
        &quot;nom&quot;: &quot;Hudson&quot;,
        &quot;prenom&quot;: &quot;Eugene&quot;,
        &quot;email&quot;: &quot;qlind@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 51,
        &quot;nom&quot;: &quot;Gislason&quot;,
        &quot;prenom&quot;: &quot;Eloise&quot;,
        &quot;email&quot;: &quot;nrussel@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 52,
        &quot;nom&quot;: &quot;Kuhlman&quot;,
        &quot;prenom&quot;: &quot;Kay&quot;,
        &quot;email&quot;: &quot;wferry@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 53,
        &quot;nom&quot;: &quot;Vandervort&quot;,
        &quot;prenom&quot;: &quot;Felton&quot;,
        &quot;email&quot;: &quot;evans.oconner@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 54,
        &quot;nom&quot;: &quot;Lakin&quot;,
        &quot;prenom&quot;: &quot;Samara&quot;,
        &quot;email&quot;: &quot;sporer.george@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 55,
        &quot;nom&quot;: &quot;Blick&quot;,
        &quot;prenom&quot;: &quot;Cassandra&quot;,
        &quot;email&quot;: &quot;stroman.camryn@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 56,
        &quot;nom&quot;: &quot;Bashirian&quot;,
        &quot;prenom&quot;: &quot;Cornelius&quot;,
        &quot;email&quot;: &quot;raynor.jayne@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 57,
        &quot;nom&quot;: &quot;Moore&quot;,
        &quot;prenom&quot;: &quot;Adrianna&quot;,
        &quot;email&quot;: &quot;gilberto.buckridge@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 58,
        &quot;nom&quot;: &quot;Larson&quot;,
        &quot;prenom&quot;: &quot;Dayna&quot;,
        &quot;email&quot;: &quot;rippin.domenica@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 59,
        &quot;nom&quot;: &quot;Feil&quot;,
        &quot;prenom&quot;: &quot;Celestine&quot;,
        &quot;email&quot;: &quot;kemmer.edwardo@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 60,
        &quot;nom&quot;: &quot;King&quot;,
        &quot;prenom&quot;: &quot;Dawn&quot;,
        &quot;email&quot;: &quot;haag.emilia@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 61,
        &quot;nom&quot;: &quot;Collins&quot;,
        &quot;prenom&quot;: &quot;Beulah&quot;,
        &quot;email&quot;: &quot;zulauf.reta@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 62,
        &quot;nom&quot;: &quot;Macejkovic&quot;,
        &quot;prenom&quot;: &quot;Zelda&quot;,
        &quot;email&quot;: &quot;qkeebler@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 63,
        &quot;nom&quot;: &quot;Emmerich&quot;,
        &quot;prenom&quot;: &quot;Cecilia&quot;,
        &quot;email&quot;: &quot;sjohns@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 64,
        &quot;nom&quot;: &quot;Zboncak&quot;,
        &quot;prenom&quot;: &quot;Odie&quot;,
        &quot;email&quot;: &quot;waltenwerth@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 65,
        &quot;nom&quot;: &quot;Jakubowski&quot;,
        &quot;prenom&quot;: &quot;Hollie&quot;,
        &quot;email&quot;: &quot;adams.bertram@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 66,
        &quot;nom&quot;: &quot;Kuhn&quot;,
        &quot;prenom&quot;: &quot;Alberta&quot;,
        &quot;email&quot;: &quot;rwolff@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 67,
        &quot;nom&quot;: &quot;Wilkinson&quot;,
        &quot;prenom&quot;: &quot;Jeffrey&quot;,
        &quot;email&quot;: &quot;metz.mandy@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 68,
        &quot;nom&quot;: &quot;Cruickshank&quot;,
        &quot;prenom&quot;: &quot;Diana&quot;,
        &quot;email&quot;: &quot;morgan.fay@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 69,
        &quot;nom&quot;: &quot;Halvorson&quot;,
        &quot;prenom&quot;: &quot;Fleta&quot;,
        &quot;email&quot;: &quot;gulgowski.rozella@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 70,
        &quot;nom&quot;: &quot;Bechtelar&quot;,
        &quot;prenom&quot;: &quot;Benedict&quot;,
        &quot;email&quot;: &quot;wilhelmine46@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 71,
        &quot;nom&quot;: &quot;Runolfsdottir&quot;,
        &quot;prenom&quot;: &quot;Laisha&quot;,
        &quot;email&quot;: &quot;manley.satterfield@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 72,
        &quot;nom&quot;: &quot;Fadel&quot;,
        &quot;prenom&quot;: &quot;Gunnar&quot;,
        &quot;email&quot;: &quot;phoebe.feil@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 73,
        &quot;nom&quot;: &quot;Hirthe&quot;,
        &quot;prenom&quot;: &quot;Narciso&quot;,
        &quot;email&quot;: &quot;hhand@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 74,
        &quot;nom&quot;: &quot;Schulist&quot;,
        &quot;prenom&quot;: &quot;Clifford&quot;,
        &quot;email&quot;: &quot;carleton02@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 75,
        &quot;nom&quot;: &quot;Walter&quot;,
        &quot;prenom&quot;: &quot;Mateo&quot;,
        &quot;email&quot;: &quot;laney24@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 76,
        &quot;nom&quot;: &quot;Johnston&quot;,
        &quot;prenom&quot;: &quot;Bernadette&quot;,
        &quot;email&quot;: &quot;dach.irma@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 77,
        &quot;nom&quot;: &quot;Gerlach&quot;,
        &quot;prenom&quot;: &quot;Orlo&quot;,
        &quot;email&quot;: &quot;ofisher@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 78,
        &quot;nom&quot;: &quot;Langworth&quot;,
        &quot;prenom&quot;: &quot;Amanda&quot;,
        &quot;email&quot;: &quot;vzemlak@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 79,
        &quot;nom&quot;: &quot;Beahan&quot;,
        &quot;prenom&quot;: &quot;Tony&quot;,
        &quot;email&quot;: &quot;braden.beatty@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 80,
        &quot;nom&quot;: &quot;Gleichner&quot;,
        &quot;prenom&quot;: &quot;Reginald&quot;,
        &quot;email&quot;: &quot;felicita.dibbert@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 81,
        &quot;nom&quot;: &quot;Smith&quot;,
        &quot;prenom&quot;: &quot;Winfield&quot;,
        &quot;email&quot;: &quot;willms.mylene@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 82,
        &quot;nom&quot;: &quot;Rippin&quot;,
        &quot;prenom&quot;: &quot;Frida&quot;,
        &quot;email&quot;: &quot;hparker@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 83,
        &quot;nom&quot;: &quot;Mraz&quot;,
        &quot;prenom&quot;: &quot;Keaton&quot;,
        &quot;email&quot;: &quot;schuppe.blair@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 84,
        &quot;nom&quot;: &quot;Dickinson&quot;,
        &quot;prenom&quot;: &quot;Jaden&quot;,
        &quot;email&quot;: &quot;lheidenreich@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 85,
        &quot;nom&quot;: &quot;Monahan&quot;,
        &quot;prenom&quot;: &quot;Juston&quot;,
        &quot;email&quot;: &quot;goodwin.thaddeus@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 86,
        &quot;nom&quot;: &quot;Kris&quot;,
        &quot;prenom&quot;: &quot;Jaida&quot;,
        &quot;email&quot;: &quot;rgaylord@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 87,
        &quot;nom&quot;: &quot;Fadel&quot;,
        &quot;prenom&quot;: &quot;Rosalyn&quot;,
        &quot;email&quot;: &quot;russel.rebecca@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 88,
        &quot;nom&quot;: &quot;Wisoky&quot;,
        &quot;prenom&quot;: &quot;Watson&quot;,
        &quot;email&quot;: &quot;skoepp@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 89,
        &quot;nom&quot;: &quot;Wisoky&quot;,
        &quot;prenom&quot;: &quot;Sonia&quot;,
        &quot;email&quot;: &quot;kamryn.pacocha@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 90,
        &quot;nom&quot;: &quot;Boehm&quot;,
        &quot;prenom&quot;: &quot;Seth&quot;,
        &quot;email&quot;: &quot;stuart.stokes@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 91,
        &quot;nom&quot;: &quot;Torp&quot;,
        &quot;prenom&quot;: &quot;Anais&quot;,
        &quot;email&quot;: &quot;tremblay.retha@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 92,
        &quot;nom&quot;: &quot;Feil&quot;,
        &quot;prenom&quot;: &quot;Emma&quot;,
        &quot;email&quot;: &quot;sigmund.schultz@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 93,
        &quot;nom&quot;: &quot;Wehner&quot;,
        &quot;prenom&quot;: &quot;Edyth&quot;,
        &quot;email&quot;: &quot;langosh.jo@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 94,
        &quot;nom&quot;: &quot;Jacobi&quot;,
        &quot;prenom&quot;: &quot;Rory&quot;,
        &quot;email&quot;: &quot;aubree.schroeder@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 95,
        &quot;nom&quot;: &quot;Leannon&quot;,
        &quot;prenom&quot;: &quot;Nedra&quot;,
        &quot;email&quot;: &quot;raphaelle.jaskolski@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 96,
        &quot;nom&quot;: &quot;Lakin&quot;,
        &quot;prenom&quot;: &quot;Reba&quot;,
        &quot;email&quot;: &quot;wisozk.amely@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 97,
        &quot;nom&quot;: &quot;Williamson&quot;,
        &quot;prenom&quot;: &quot;Adrain&quot;,
        &quot;email&quot;: &quot;kmarvin@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 98,
        &quot;nom&quot;: &quot;Casper&quot;,
        &quot;prenom&quot;: &quot;Garett&quot;,
        &quot;email&quot;: &quot;ybrown@example.com&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 99,
        &quot;nom&quot;: &quot;Wyman&quot;,
        &quot;prenom&quot;: &quot;Alexis&quot;,
        &quot;email&quot;: &quot;kutch.krystal@example.org&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 100,
        &quot;nom&quot;: &quot;Reichert&quot;,
        &quot;prenom&quot;: &quot;Jamaal&quot;,
        &quot;email&quot;: &quot;giles60@example.net&quot;,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-employes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-employes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-employes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-employes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-employes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-employes" data-method="GET"
      data-path="api/employes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-employes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-employes"
                    onclick="tryItOut('GETapi-employes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-employes"
                    onclick="cancelTryOut('GETapi-employes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-employes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/employes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-employes">POST api/employes</h2>

<p>
</p>



<span id="example-requests-POSTapi-employes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/employes" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"nom\": \"architecto\",
    \"prenom\": \"architecto\",
    \"email\": \"zbailey@example.net\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/employes"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "nom": "architecto",
    "prenom": "architecto",
    "email": "zbailey@example.net"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-employes">
</span>
<span id="execution-results-POSTapi-employes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-employes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-employes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-employes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-employes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-employes" data-method="POST"
      data-path="api/employes"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-employes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-employes"
                    onclick="tryItOut('POSTapi-employes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-employes"
                    onclick="cancelTryOut('POSTapi-employes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-employes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/employes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-employes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="nom"                data-endpoint="POSTapi-employes"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>prenom</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="prenom"                data-endpoint="POSTapi-employes"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-employes"
               value="zbailey@example.net"
               data-component="body">
    <br>
<p>Must be a valid email address. Example: <code>zbailey@example.net</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-employes--id-">GET api/employes/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-employes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/employes/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/employes/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-employes--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;nom&quot;: &quot;Bradtke&quot;,
    &quot;prenom&quot;: &quot;Velda&quot;,
    &quot;email&quot;: &quot;carleton72@example.org&quot;,
    &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-employes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-employes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-employes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-employes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-employes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-employes--id-" data-method="GET"
      data-path="api/employes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-employes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-employes--id-"
                    onclick="tryItOut('GETapi-employes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-employes--id-"
                    onclick="cancelTryOut('GETapi-employes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-employes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/employes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-employes--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the employe. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-DELETEapi-employes--id-">DELETE api/employes/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-employes--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/employes/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/employes/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-employes--id-">
</span>
<span id="execution-results-DELETEapi-employes--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-employes--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-employes--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-employes--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-employes--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-employes--id-" data-method="DELETE"
      data-path="api/employes/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-employes--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-employes--id-"
                    onclick="tryItOut('DELETEapi-employes--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-employes--id-"
                    onclick="cancelTryOut('DELETEapi-employes--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-employes--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/employes/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-employes--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-employes--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the employe. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-GETapi-voitures">GET api/voitures</h2>

<p>
</p>



<span id="example-requests-GETapi-voitures">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/voitures" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/voitures"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-voitures">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;modele&quot;: &quot;deserunt&quot;,
        &quot;nb_places&quot;: 9,
        &quot;employe_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;modele&quot;: &quot;distinctio&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 3,
        &quot;modele&quot;: &quot;voluptatem&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 3,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 4,
        &quot;modele&quot;: &quot;omnis&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 4,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 5,
        &quot;modele&quot;: &quot;sit&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 4,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 6,
        &quot;modele&quot;: &quot;necessitatibus&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 6,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 7,
        &quot;modele&quot;: &quot;non&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 6,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 8,
        &quot;modele&quot;: &quot;eius&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 8,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 9,
        &quot;modele&quot;: &quot;libero&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 9,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 10,
        &quot;modele&quot;: &quot;vel&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 9,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 11,
        &quot;modele&quot;: &quot;nulla&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 10,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 12,
        &quot;modele&quot;: &quot;id&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 10,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 13,
        &quot;modele&quot;: &quot;qui&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 11,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 14,
        &quot;modele&quot;: &quot;porro&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 11,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 15,
        &quot;modele&quot;: &quot;et&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 13,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 16,
        &quot;modele&quot;: &quot;nobis&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 13,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 17,
        &quot;modele&quot;: &quot;odio&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 16,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 18,
        &quot;modele&quot;: &quot;sapiente&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 17,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 19,
        &quot;modele&quot;: &quot;temporibus&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 19,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 20,
        &quot;modele&quot;: &quot;aut&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 19,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 21,
        &quot;modele&quot;: &quot;aut&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 21,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 22,
        &quot;modele&quot;: &quot;perspiciatis&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 21,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 23,
        &quot;modele&quot;: &quot;quam&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 22,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 24,
        &quot;modele&quot;: &quot;consectetur&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 22,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 25,
        &quot;modele&quot;: &quot;reprehenderit&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 23,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 26,
        &quot;modele&quot;: &quot;omnis&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 25,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 27,
        &quot;modele&quot;: &quot;quibusdam&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 26,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 28,
        &quot;modele&quot;: &quot;at&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 27,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 29,
        &quot;modele&quot;: &quot;eveniet&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 30,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 30,
        &quot;modele&quot;: &quot;voluptas&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 30,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 31,
        &quot;modele&quot;: &quot;sed&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 32,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 32,
        &quot;modele&quot;: &quot;autem&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 33,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 33,
        &quot;modele&quot;: &quot;minus&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 33,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 34,
        &quot;modele&quot;: &quot;est&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 34,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 35,
        &quot;modele&quot;: &quot;tempora&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 35,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 36,
        &quot;modele&quot;: &quot;sunt&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 36,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 37,
        &quot;modele&quot;: &quot;non&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 39,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 38,
        &quot;modele&quot;: &quot;reiciendis&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 39,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 39,
        &quot;modele&quot;: &quot;incidunt&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 41,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 40,
        &quot;modele&quot;: &quot;ut&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 41,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 41,
        &quot;modele&quot;: &quot;in&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 42,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 42,
        &quot;modele&quot;: &quot;fugit&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 42,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 43,
        &quot;modele&quot;: &quot;amet&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 43,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 44,
        &quot;modele&quot;: &quot;quia&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 43,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 45,
        &quot;modele&quot;: &quot;error&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 44,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 46,
        &quot;modele&quot;: &quot;ut&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 45,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 47,
        &quot;modele&quot;: &quot;quos&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 46,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 48,
        &quot;modele&quot;: &quot;et&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 47,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 49,
        &quot;modele&quot;: &quot;ut&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 47,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 50,
        &quot;modele&quot;: &quot;nesciunt&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 50,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 51,
        &quot;modele&quot;: &quot;sit&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 52,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 52,
        &quot;modele&quot;: &quot;illum&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 52,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 53,
        &quot;modele&quot;: &quot;omnis&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 53,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 54,
        &quot;modele&quot;: &quot;qui&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 53,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 55,
        &quot;modele&quot;: &quot;similique&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 54,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 56,
        &quot;modele&quot;: &quot;dicta&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 55,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 57,
        &quot;modele&quot;: &quot;tenetur&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 55,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 58,
        &quot;modele&quot;: &quot;error&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 56,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 59,
        &quot;modele&quot;: &quot;debitis&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 58,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 60,
        &quot;modele&quot;: &quot;est&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 58,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 61,
        &quot;modele&quot;: &quot;qui&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 61,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 62,
        &quot;modele&quot;: &quot;rem&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 61,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 63,
        &quot;modele&quot;: &quot;facilis&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 62,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 64,
        &quot;modele&quot;: &quot;officia&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 64,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 65,
        &quot;modele&quot;: &quot;fugit&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 64,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 66,
        &quot;modele&quot;: &quot;eos&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 66,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 67,
        &quot;modele&quot;: &quot;officiis&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 67,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 68,
        &quot;modele&quot;: &quot;aut&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 68,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 69,
        &quot;modele&quot;: &quot;laboriosam&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 68,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 70,
        &quot;modele&quot;: &quot;ipsum&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 69,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 71,
        &quot;modele&quot;: &quot;nisi&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 69,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 72,
        &quot;modele&quot;: &quot;soluta&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 73,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 73,
        &quot;modele&quot;: &quot;culpa&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 73,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 74,
        &quot;modele&quot;: &quot;iure&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 75,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 75,
        &quot;modele&quot;: &quot;assumenda&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 77,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 76,
        &quot;modele&quot;: &quot;facilis&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 78,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 77,
        &quot;modele&quot;: &quot;molestiae&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 78,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 78,
        &quot;modele&quot;: &quot;deserunt&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 79,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 79,
        &quot;modele&quot;: &quot;provident&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 80,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 80,
        &quot;modele&quot;: &quot;ut&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 80,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 81,
        &quot;modele&quot;: &quot;provident&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 81,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 82,
        &quot;modele&quot;: &quot;magni&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 81,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 83,
        &quot;modele&quot;: &quot;eum&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 82,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 84,
        &quot;modele&quot;: &quot;incidunt&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 82,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 85,
        &quot;modele&quot;: &quot;sequi&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 83,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 86,
        &quot;modele&quot;: &quot;nisi&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 83,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 87,
        &quot;modele&quot;: &quot;animi&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 84,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 88,
        &quot;modele&quot;: &quot;exercitationem&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 85,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 89,
        &quot;modele&quot;: &quot;temporibus&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 86,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 90,
        &quot;modele&quot;: &quot;asperiores&quot;,
        &quot;nb_places&quot;: 4,
        &quot;employe_id&quot;: 87,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 91,
        &quot;modele&quot;: &quot;impedit&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 87,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 92,
        &quot;modele&quot;: &quot;qui&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 88,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 93,
        &quot;modele&quot;: &quot;nesciunt&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 89,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 94,
        &quot;modele&quot;: &quot;et&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 90,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 95,
        &quot;modele&quot;: &quot;nostrum&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 91,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 96,
        &quot;modele&quot;: &quot;a&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 91,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 97,
        &quot;modele&quot;: &quot;qui&quot;,
        &quot;nb_places&quot;: 3,
        &quot;employe_id&quot;: 92,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 98,
        &quot;modele&quot;: &quot;magnam&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 93,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 99,
        &quot;modele&quot;: &quot;architecto&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 93,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 100,
        &quot;modele&quot;: &quot;sint&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 95,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 101,
        &quot;modele&quot;: &quot;culpa&quot;,
        &quot;nb_places&quot;: 2,
        &quot;employe_id&quot;: 96,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 102,
        &quot;modele&quot;: &quot;et&quot;,
        &quot;nb_places&quot;: 5,
        &quot;employe_id&quot;: 96,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 103,
        &quot;modele&quot;: &quot;odio&quot;,
        &quot;nb_places&quot;: 7,
        &quot;employe_id&quot;: 97,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    },
    {
        &quot;id&quot;: 104,
        &quot;modele&quot;: &quot;id&quot;,
        &quot;nb_places&quot;: 6,
        &quot;employe_id&quot;: 97,
        &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
    }
]</code>
 </pre>
    </span>
<span id="execution-results-GETapi-voitures" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-voitures"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-voitures"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-voitures" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-voitures">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-voitures" data-method="GET"
      data-path="api/voitures"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-voitures', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-voitures"
                    onclick="tryItOut('GETapi-voitures');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-voitures"
                    onclick="cancelTryOut('GETapi-voitures');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-voitures"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/voitures</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-voitures"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-voitures"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                    <h2 id="endpoints-POSTapi-voitures">POST api/voitures</h2>

<p>
</p>



<span id="example-requests-POSTapi-voitures">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/voitures" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"modele\": \"architecto\",
    \"nb_places\": 4,
    \"employe_id\": \"architecto\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/voitures"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "modele": "architecto",
    "nb_places": 4,
    "employe_id": "architecto"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-voitures">
</span>
<span id="execution-results-POSTapi-voitures" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-voitures"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-voitures"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-voitures" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-voitures">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-voitures" data-method="POST"
      data-path="api/voitures"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-voitures', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-voitures"
                    onclick="tryItOut('POSTapi-voitures');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-voitures"
                    onclick="cancelTryOut('POSTapi-voitures');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-voitures"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/voitures</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-voitures"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-voitures"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>modele</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="modele"                data-endpoint="POSTapi-voitures"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nb_places</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nb_places"                data-endpoint="POSTapi-voitures"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 9. Example: <code>4</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>employe_id</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="employe_id"                data-endpoint="POSTapi-voitures"
               value="architecto"
               data-component="body">
    <br>
<p>The <code>id</code> of an existing record in the employes table. Example: <code>architecto</code></p>
        </div>
        </form>

                    <h2 id="endpoints-GETapi-voitures--id-">GET api/voitures/{id}</h2>

<p>
</p>



<span id="example-requests-GETapi-voitures--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/voitures/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/voitures/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-voitures--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <details class="annotation">
            <summary style="cursor: pointer;">
                <small onclick="textContent = parentElement.parentElement.open ? 'Show headers' : 'Hide headers'">Show headers</small>
            </summary>
            <pre><code class="language-http">cache-control: no-cache, private
content-type: application/json
access-control-allow-origin: *
 </code></pre></details>         <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;modele&quot;: &quot;deserunt&quot;,
    &quot;nb_places&quot;: 9,
    &quot;employe_id&quot;: 1,
    &quot;created_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-03-22T15:31:19.000000Z&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-voitures--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-voitures--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-voitures--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-voitures--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-voitures--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-voitures--id-" data-method="GET"
      data-path="api/voitures/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-voitures--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-voitures--id-"
                    onclick="tryItOut('GETapi-voitures--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-voitures--id-"
                    onclick="cancelTryOut('GETapi-voitures--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-voitures--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/voitures/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-voitures--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the voiture. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="endpoints-PUTapi-voitures--id-">PUT api/voitures/{id}</h2>

<p>
</p>



<span id="example-requests-PUTapi-voitures--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/voitures/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"modele\": \"architecto\",
    \"nb_places\": 4
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/voitures/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "modele": "architecto",
    "nb_places": 4
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-PUTapi-voitures--id-">
</span>
<span id="execution-results-PUTapi-voitures--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-voitures--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-voitures--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-voitures--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-voitures--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-voitures--id-" data-method="PUT"
      data-path="api/voitures/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-voitures--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-voitures--id-"
                    onclick="tryItOut('PUTapi-voitures--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-voitures--id-"
                    onclick="cancelTryOut('PUTapi-voitures--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-voitures--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/voitures/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/voitures/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-voitures--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the voiture. Example: <code>1</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>modele</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="modele"                data-endpoint="PUTapi-voitures--id-"
               value="architecto"
               data-component="body">
    <br>
<p>Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>nb_places</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="nb_places"                data-endpoint="PUTapi-voitures--id-"
               value="4"
               data-component="body">
    <br>
<p>Must be at least 1. Must not be greater than 9. Example: <code>4</code></p>
        </div>
        </form>

                    <h2 id="endpoints-DELETEapi-voitures--id-">DELETE api/voitures/{id}</h2>

<p>
</p>



<span id="example-requests-DELETEapi-voitures--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/voitures/1" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/voitures/1"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-DELETEapi-voitures--id-">
</span>
<span id="execution-results-DELETEapi-voitures--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-voitures--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-voitures--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-voitures--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-voitures--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-voitures--id-" data-method="DELETE"
      data-path="api/voitures/{id}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-voitures--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-voitures--id-"
                    onclick="tryItOut('DELETEapi-voitures--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-voitures--id-"
                    onclick="cancelTryOut('DELETEapi-voitures--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-voitures--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/voitures/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-voitures--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-voitures--id-"
               value="1"
               data-component="url">
    <br>
<p>The ID of the voiture. Example: <code>1</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
