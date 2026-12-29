// Weight calculator on /nickel-alloy-weight-calculator. Sizes in mm, length in m, density in g/cm3, results in kg.
(function () {
  var form = document.getElementById('exCalc');
  var f = form.elements;
  var error = document.getElementById('exCalcError');
  var last = '';

  function show(id, text) { document.getElementById(id).textContent = text; }
  function kg(v) {
    var digits = v >= 1000 ? 0 : v >= 100 ? 1 : v >= 1 ? 2 : 3;
    return v.toLocaleString('en-US', { minimumFractionDigits: digits, maximumFractionDigits: digits }) + ' kg';
  }
  function num(name) { return parseFloat(f[name].value) || 0; }

  function update() {
    var shape = f.shape.value;
    var density = parseFloat(f.density.value);
    var area = 0; // mm2, seen from the end
    var problem = '';
    form.querySelectorAll('[data-for]').forEach(function (label) {
      label.hidden = label.getAttribute('data-for').split(' ').indexOf(shape) < 0;
    });

    if (shape === 'pipe') {
      if (num('t') * 2 > num('d')) problem = 'The wall is too thick for this diameter. Please check the two sizes.';
      area = Math.PI * (num('d') - num('t')) * num('t');
    } else if (shape === 'round') {
      area = Math.PI * num('d') * num('d') / 4;
    } else if (shape === 'hex') {
      area = Math.sqrt(3) / 2 * num('s') * num('s');
    } else if (shape === 'flat' || shape === 'sheet') {
      area = num('w') * num('h');
    }

    var piece, unit;
    if (shape === 'ring') {
      if (num('i') >= num('d')) problem = 'The inside diameter must be smaller than the outside diameter.';
      piece = Math.PI * (num('d') * num('d') - num('i') * num('i')) / 4 * num('h') * density / 1e6;
      unit = 0;
    } else {
      piece = area * num('l') * density / 1000;
      unit = shape === 'sheet' ? num('h') * density : area * density / 1000;
    }
    var pieces = Math.max(0, Math.round(num('n')));
    var ok = !problem && piece > 0 && pieces > 0;

    error.hidden = !problem;
    error.textContent = problem;
    show('exTotal', ok ? kg(piece * pieces) : '–');
    show('exPiece', ok ? kg(piece) : '–');
    show('exUnitName', shape === 'sheet' ? 'Per square metre' : 'Per metre');
    document.getElementById('exUnitName').parentNode.hidden = shape === 'ring';
    show('exUnit', ok && unit ? kg(unit) : '–');
    document.getElementById('exPerKgRow').hidden = shape === 'ring' || shape === 'sheet';
    show('exPerKg', ok && unit ? (1 / unit).toLocaleString('en-US', { maximumSignificantDigits: 3 }) + ' m' : '–');

    var size = {
      pipe: num('d') + ' × ' + num('t') + ' mm',
      round: num('d') + ' mm',
      hex: num('s') + ' mm across flats',
      flat: num('w') + ' × ' + num('h') + ' mm',
      sheet: num('w') + ' mm × ' + num('h') + ' mm',
      ring: num('d') + ' × ' + num('i') + ' × ' + num('h') + ' mm'
    }[shape];
    last = ok ? f.density.selectedOptions[0].text + ', ' + f.shape.selectedOptions[0].text.toLowerCase() + ', ' + size +
      (shape === 'ring' ? '' : ', length ' + num('l') + ' m') + ', ' + pieces + ' pieces, about ' + kg(piece * pieces) + '. Delivery to: ' : '';
  }

  f.nps.addEventListener('change', function () {
    var v = f.nps.value.split('|');
    if (v.length === 2) { f.d.value = v[0]; f.t.value = v[1]; }
  });
  ['d', 't'].forEach(function (name) { f[name].addEventListener('input', function () { f.nps.value = ''; }); });
  form.addEventListener('input', update);
  form.addEventListener('change', update);
  form.addEventListener('submit', function (e) { e.preventDefault(); });
  document.getElementById('exCalcQuote').addEventListener('click', function () {
    var message = document.querySelector('#exQuotePopup [name=message]');
    if (message && last && !message.value) message.value = last;
    if (window.exOpenQuote) window.exOpenQuote(); else location.href = '/contact-us';
  });
  update();
})();
