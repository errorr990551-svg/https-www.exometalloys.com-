// AI assistants in the browser (WebMCP) can open the quote form and fill it in. Only the visitor can send it.
(function () {
  var form = document.querySelector('#exQuotePopup .exq-form');
  if (!form || !window.exOpenQuote || !navigator.modelContext || !navigator.modelContext.registerTool) return;
  navigator.modelContext.registerTool({
    name: 'request_quote',
    description: 'Opens the quote form of EXOMET ALLOYS and fills it in for a price on nickel alloy pipe, fittings, bar, sheet, wire or forgings. The visitor checks the form and sends it.',
    inputSchema: {
      type: 'object',
      properties: {
        message: { type: 'string', description: 'Alloy, product, size, quantity and delivery country' },
        name: { type: 'string', description: 'Name of the buyer' },
        email: { type: 'string', description: 'Email of the buyer' },
        company: { type: 'string', description: 'Company of the buyer' },
        phone: { type: 'string', description: 'Phone number with country code' }
      },
      required: ['message']
    },
    execute: function (input) {
      window.exOpenQuote();
      ['message', 'name', 'email', 'company', 'phone'].forEach(function (key) {
        var field = form.elements[key];
        if (input && typeof input[key] === 'string') field.value = input[key].slice(0, field.maxLength);
      });
      return Promise.resolve({ content: [{ type: 'text', text: 'The quote form is open and filled in. Nothing is sent yet: the visitor must check it and press Send Request.' }] });
    }
  });
})();
