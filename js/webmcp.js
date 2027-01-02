/*
 * Browser tools for AI agents (WebMCP, https://webmachinelearning.github.io/webmcp/).
 * In a browser with an AI agent that supports WebMCP, these
 * let the agent look things up on mms-gaming.com, open pages and fill in the
 * Contact Us form for the visitor (the visitor still presses Send).
 * Lookups use the site's read-only MCP endpoint (/mcp, mcp.php).
 * Loaded on every page by templates/footer.php (and the plain HTML pages).
 * Does nothing in browsers without WebMCP.
 */
(function () {
  'use strict';
  // Chrome 150 moved the API to document.modelContext; 152 removed the navigator one.
  // The draft standard has since renamed it window.toolManager.
  var contexts = [window.toolManager, document.modelContext, window.navigator.modelContext].filter(function (mc, i, all) {
    return mc && typeof mc.registerTool === 'function' && all.indexOf(mc) === i;
  });
  var PREFILL_KEY = 'mmsg-contact-prefill';

  function text(value) {
    return { content: [{ type: 'text', text: typeof value === 'string' ? value : JSON.stringify(value, null, 2) }] };
  }

  // Calls a tool on the site's MCP endpoint and returns its result.
  function callSite(name, args) {
    return fetch('/mcp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
      body: JSON.stringify({ jsonrpc: '2.0', id: Date.now(), method: 'tools/call', params: { name: name, arguments: args || {} } })
    }).then(function (res) { return res.json(); }).then(function (reply) {
      if (reply.error) throw new Error(reply.error.message);
      return reply.result;
    });
  }

  function siteTool(name, description, inputSchema) {
    return {
      name: name,
      description: description,
      inputSchema: inputSchema || { type: 'object', properties: {} },
      annotations: { readOnlyHint: true },
      execute: function (args) { return callSite(name, args); }
    };
  }

  // Fills the Contact Us form on this page; returns false if it isn't here.
  function fillContactForm(data) {
    var form = document.forms.freecontactform;
    if (!form) return false;
    var fields = { Full_Name: data.name, Email_Address: data.email, Telephone_Number: data.phone, Your_Message: data.message };
    Object.keys(fields).forEach(function (field) {
      if (fields[field] && form.elements[field]) {
        form.elements[field].value = String(fields[field]);
        form.elements[field].dispatchEvent(new Event('input', { bubbles: true }));
      }
    });
    (form.elements.AntiSpam || form.elements.Full_Name).focus();
    return true;
  }

  // A form filled in before the agent opened the contact page.
  try {
    var pending = sessionStorage.getItem(PREFILL_KEY);
    if (pending && document.forms.freecontactform) {
      sessionStorage.removeItem(PREFILL_KEY);
      var fill = function () { fillContactForm(JSON.parse(pending)); };
      if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fill); else fill();
    }
  } catch (e) { /* storage blocked: nothing to restore */ }

  if (!contexts.length) return;

  var PAGES = {
    home: '/', showcase: '/Showcase/', our_games: '/Unity-Games.php', free_games: '/Free-Games.php', blog: '/blog/',
    about: '/about.php', contact: '/contactform.html', store: '/Store.php', scoreboard: '/Scoreboard.php',
    services: '/#studio-pricing'
  };

  var tools = [
    siteTool('list_games', "Lists the games made by MM's Gaming Community, with a summary, platforms and where to play or buy each one."),
    siteTool('get_game', 'Full details for one of our games: description, features, release date, platforms, price, controls, trailer, store links and press kit.', {
      type: 'object',
      properties: { game: { type: 'string', description: 'Game name or slug, e.g. "Ricomet", "ZombCube" or "Imprecision".' } },
      required: ['game']
    }),
    siteTool('list_blog_posts', 'Newest posts from the indie gaming news blog, optionally only those that mention a search phrase.', {
      type: 'object',
      properties: {
        search: { type: 'string', description: 'Only posts that mention this phrase.' },
        limit: { type: 'integer', minimum: 1, maximum: 50, description: 'How many posts, newest first.' }
      }
    }),
    siteTool('get_services', 'Studio services for game developers with prices: free browser game hosting, publishing, indie game marketing and Unity development.'),
    siteTool('get_contact_info', "Email, contact form, Discord and social media for MM's Gaming Community."),
    {
      name: 'open_page',
      description: 'Opens a page of mms-gaming.com in this tab: a site section, or one of our games by its slug (from list_games).',
      inputSchema: {
        type: 'object',
        properties: {
          page: { type: 'string', enum: Object.keys(PAGES), description: 'A site section.' },
          game: { type: 'string', description: 'A game slug instead, e.g. "ZombCube".' }
        }
      },
      execute: function (args) {
        var path = args && args.game ? '/' + encodeURIComponent(String(args.game).replace(/[^A-Za-z0-9_-]/g, '')) + '/' : PAGES[args && args.page];
        if (!path) return Promise.resolve(text('Unknown page. Choose one of: ' + Object.keys(PAGES).join(', ') + ', or give a game slug.'));
        window.location.assign(path);
        return Promise.resolve(text('Opening https://mms-gaming.com' + path));
      }
    },
    {
      name: 'fill_contact_form',
      description: 'Fills in the Contact Us form for the visitor (opening the contact page if needed). It does not send it: the visitor answers the anti-spam question and presses Send.',
      inputSchema: {
        type: 'object',
        properties: {
          name: { type: 'string', description: "The visitor's full name." },
          email: { type: 'string', description: "The visitor's email address, for the reply." },
          phone: { type: 'string', description: 'Optional phone number.' },
          message: { type: 'string', description: 'The message, e.g. a quote request for publishing or marketing.' }
        },
        required: ['name', 'email', 'message']
      },
      execute: function (args) {
        if (fillContactForm(args)) {
          return Promise.resolve(text('The contact form is filled in. The visitor needs to answer the anti-spam question and press Send Message.'));
        }
        try { sessionStorage.setItem(PREFILL_KEY, JSON.stringify(args)); } catch (e) { /* the visitor types it instead */ }
        window.location.assign('/contactform.html');
        return Promise.resolve(text('Opening the contact page and filling in the form. The visitor then answers the anti-spam question and presses Send Message.'));
      }
    }
  ];

  // toolManager takes the description, schemas and hints in a group of their own.
  function forToolManager(tool) {
    var readOnly = !!(tool.annotations && tool.annotations.readOnlyHint);
    return {
      name: tool.name,
      naturalLanguageProperties: {
        description: tool.description,
        inputSchema: tool.inputSchema,
        outputSchema: { type: 'object' },
        annotations: { effectHint: readOnly ? 'none' : 'modifies', outputTrustHint: 'trusted', audienceHint: 'user' }
      },
      execute: tool.execute
    };
  }

  function problem(e) {
    if (window.console) console.warn('WebMCP tool not registered:', e);
  }

  contexts.forEach(function (mc) {
    tools.forEach(function (tool) {
      try {
        // Newer versions return a promise.
        Promise.resolve(mc.registerTool(mc === window.toolManager ? forToolManager(tool) : tool)).catch(problem);
      } catch (e) { problem(e); }
    });
  });
}());
