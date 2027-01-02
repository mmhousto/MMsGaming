/*
 * Browser tools for AI agents (WebMCP, https://webmachinelearning.github.io/webmcp/)
 * on the portal's home page. They only read what the page already shows
 * (#dp-agent-data) or open an order link. Nothing here signs in, sends an
 * order, pays, or can see an account: the visitor does those steps.
 * Does nothing in browsers without WebMCP.
 */
(function () {
  'use strict';
  // Chrome 150 moved the API to document.modelContext; 152 removed the navigator one.
  // The draft standard has since renamed it window.toolManager.
  var contexts = [window.toolManager, document.modelContext, window.navigator.modelContext].filter(function (mc, i, all) {
    return mc && typeof mc.registerTool === 'function' && all.indexOf(mc) === i;
  });
  var source = document.getElementById('dp-agent-data');
  if (!contexts.length || !source) return;

  var data = JSON.parse(source.textContent);
  var keys = data.options.map(function (o) { return o.service; });

  function reply(value) {
    return Promise.resolve({ content: [{ type: 'text', text: typeof value === 'string' ? value : JSON.stringify(value, null, 2) }] });
  }

  var nothing = { type: 'object', properties: {} };
  var tools = [
    {
      name: 'list_services',
      description: 'Everything that can be ordered or quoted here: marketing, publishing, Unity development and websites, with prices, what the order form asks for, how many days ahead to order, and the order link.',
      inputSchema: nothing,
      annotations: { readOnlyHint: true },
      execute: function () { return reply(data.options); }
    },
    {
      name: 'get_contact_info',
      description: "Email, phone, contact form and Discord for MM's Gaming Community, for questions before ordering.",
      inputSchema: nothing,
      annotations: { readOnlyHint: true },
      execute: function () { return reply(data.contact); }
    },
    {
      name: 'start_order',
      description: 'Opens the page where the visitor starts an order for one service. It does not place an order or pay: the visitor signs in or creates an account, fills in the order and pays with PayPal.',
      inputSchema: {
        type: 'object',
        properties: { service: { type: 'string', enum: keys, description: 'The service to order, from list_services.' } },
        required: ['service']
      },
      annotations: { readOnlyHint: false },
      execute: function (args) {
        var key = args && args.service;
        if (keys.indexOf(key) === -1) return reply('Unknown service. Choose one of: ' + keys.join(', ') + '.');
        // The page's own Order button, which is right for both signed-in and new visitors.
        var button = document.querySelector('a[href$="?service=' + key + '"]');
        if (!button) return reply('That service has no order button on this page.');
        window.location.assign(button.href);
        return reply('Opening the order page. The visitor takes it from there.');
      }
    }
  ];

  function problem(e) {
    if (window.console) console.warn('WebMCP tool not registered:', e);
  }
  // toolManager takes the description, schemas and hints in a group of their own.
  function forToolManager(tool) {
    return {
      name: tool.name,
      naturalLanguageProperties: {
        description: tool.description,
        inputSchema: tool.inputSchema,
        outputSchema: { type: 'object' },
        annotations: { effectHint: tool.annotations.readOnlyHint ? 'none' : 'modifies', outputTrustHint: 'trusted', audienceHint: 'user' }
      },
      execute: tool.execute
    };
  }
  contexts.forEach(function (mc) {
    tools.forEach(function (tool) {
      if (mc === window.toolManager) tool = forToolManager(tool);
      try {
        // Newer versions return a promise.
        Promise.resolve(mc.registerTool(tool)).catch(problem);
      } catch (e) { problem(e); }
    });
  });
}());
