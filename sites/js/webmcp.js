/*
 * Browser tools for AI agents (WebMCP, https://webmachinelearning.github.io/webmcp/):
 * look up the websites we sell and how to reach us, and open the order form.
 * Nothing here orders, pays or sends anything, and nothing is fetched: the
 * answers are in the page (#agent-data, from lib/sites.php).
 * Does nothing in browsers without WebMCP.
 */
(function () {
  'use strict';
  // The API has moved twice: window.toolManager in the current draft,
  // document.modelContext in Chrome 150 and later, navigator.modelContext before.
  var registry = window.toolManager || document.modelContext || navigator.modelContext;
  if (!registry || typeof registry.registerTool !== 'function') return;

  var data = JSON.parse(document.getElementById('agent-data').textContent);
  var websites = data.options.websites;
  var none = { type: 'object', properties: {}, additionalProperties: false };

  function tool(name, title, description, inputSchema, readOnly, run) {
    var output = { type: 'object' };
    return {
      name: name,
      title: title,
      description: description,
      inputSchema: inputSchema,
      outputSchema: output,
      annotations: { readOnlyHint: readOnly },
      // The same again, where the current draft looks for it.
      naturalLanguageProperties: {
        title: title,
        description: description,
        inputSchema: inputSchema,
        outputSchema: output,
        annotations: { effectHint: readOnly ? 'none' : 'modifies', outputTrustHint: 'trusted' }
      },
      execute: function (args) { return Promise.resolve(run(args || {})); }
    };
  }

  var tools = [
    tool('get_website_options', 'Websites and prices',
      'The websites we build for small businesses: prices, what is and isn’t included, how ordering works, and answers to common questions.',
      none, true, function () { return data.options; }),
    tool('get_contact_info', 'Contact details',
      'How to reach MM’s Gaming Community, who build the websites: phone, email and contact form.',
      none, true, function () { return data.contact; }),
    tool('open_order_page', 'Open the order form',
      'Opens the order form for one of the websites in this tab. It doesn’t order or pay: the visitor creates an account or signs in, fills in the form and pays.',
      {
        type: 'object',
        properties: { website: { type: 'string', enum: websites.map(function (w) { return w.id; }), description: 'Which website, by its id from get_website_options.' } },
        required: ['website'],
        additionalProperties: false
      }, false, function (args) {
        // Only ever one of our own order links, whatever the agent sends.
        var chosen = websites.filter(function (w) { return w.id === args.website; })[0];
        if (!chosen) return { error: 'Unknown website. Choose one of: ' + websites.map(function (w) { return w.id; }).join(', ') + '.' };
        window.location.assign(chosen.order_url);
        return { opening: chosen.order_url };
      })
  ];

  tools.forEach(function (t) {
    // registerTool returns a promise in newer browsers and throws in older ones.
    try {
      Promise.resolve(registry.registerTool(t)).catch(function (e) { console.warn('WebMCP tool not registered:', t.name, e); });
    } catch (e) {
      console.warn('WebMCP tool not registered:', t.name, e);
    }
  });
}());
