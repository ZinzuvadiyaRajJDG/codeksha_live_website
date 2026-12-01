/* Codeksha shared form validation (name / mobile / email). Loaded once from inc/partials/head.php.
   window.CKV.phone(v) / .email(v) / .name(v) return '' when fine, else a friendly message.
   window.CKV.formError(form) checks every name/email/phone field of a form, returns the first message ('' = ok)
   and leaves the offending input in CKV.badEl. All tel[name=phone] inputs are also made digits-only automatically. */
(function () {
  'use strict';
  var TLDS = {};
  ('com net org edu gov mil int info biz name pro mobi asia travel jobs aero coop museum xyz online site store tech app dev ai shop blog cloud digital email agency academy school college institute education training solutions services company consulting design studio media news live life world today global zone space website link click top club vip work works fun group team network systems software tools expert guru ninja rocks social city center page one ltd inc llc ' +
    'ac ad ae af ag ai al am ao aq ar as at au aw ax az ba bb bd be bf bg bh bi bj bm bn bo br bs bt bw by bz ca cc cd cf cg ch ci ck cl cm cn co cr cu cv cw cx cy cz de dj dk dm do dz ec ee eg er es et eu fi fj fk fm fo fr ga gd ge gf gg gh gi gl gm gn gp gq gr gs gt gu gw gy hk hm hn hr ht hu id ie il im in io iq ir is it je jm jo jp ke kg kh ki km kn kp kr kw ky kz la lb lc li lk lr ls lt lu lv ly ma mc md me mg mh mk ml mm mn mo mp mq mr ms mt mu mv mw mx my mz na nc ne nf ng ni nl no np nr nu nz om pa pe pf pg ph pk pl pm pn pr ps pt pw py qa re ro rs ru rw sa sb sc sd se sg sh si sk sl sm sn so sr ss st su sv sx sy sz tc td tf tg th tj tk tl tm tn to tr tt tv tw tz ua ug uk us uy uz va vc ve vg vi vn vu wf ws ye yt za zm zw')
    .split(' ').forEach(function (t) { TLDS[t] = 1; });
  var TYPO_TLD = { con: 'com', cmo: 'com', ocm: 'com', vom: 'com', xom: 'com', coom: 'com', comm: 'com', cim: 'com', clm: 'com', cpm: 'com', comn: 'com', cok: 'com', nett: 'net', ney: 'net', ogr: 'org', orgg: 'org' };
  var TYPO_DOMAIN = { 'gmial.com': 'gmail.com', 'gmai.com': 'gmail.com', 'gamil.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gnail.com': 'gmail.com', 'gmil.com': 'gmail.com', 'gmail.co': 'gmail.com', 'gmaill.com': 'gmail.com', 'gimail.com': 'gmail.com',
    'yaho.com': 'yahoo.com', 'yahooo.com': 'yahoo.com', 'yahoo.co': 'yahoo.com', 'yhoo.com': 'yahoo.com', 'hotmial.com': 'hotmail.com', 'hotmai.com': 'hotmail.com', 'hotnail.com': 'hotmail.com',
    'outlok.com': 'outlook.com', 'outllook.com': 'outlook.com', 'outlook.co': 'outlook.com' };
  var FAKE = ['6789012345', '7890123456', '9876543210', '8765432109', '9123456789'];

  function phone(v) {
    v = (v || '').trim();
    var d = v.replace(/\D/g, ''), n = d.length, nat;
    if (!n) return 'Please enter your mobile number.';
    if (/[^\d\s()+\-]/.test(v)) return 'Numbers only, please.';
    var intl = v.charAt(0) === '+' && d.slice(0, 2) !== '91';        // a foreign number such as +1 415 555 0132
    if (intl) return (n >= 10 && n <= 15) ? '' : 'Please enter a valid number with country code (10 to 15 digits).';
    if (n < 10) return 'A mobile number has 10 digits. You have entered ' + n + ', so ' + (10 - n) + ' more to go.';
    if (n === 10) nat = d;
    else if (n === 11 && d.charAt(0) === '0') nat = d.slice(1);
    else if (n === 12 && d.slice(0, 2) === '91') nat = d.slice(2);
    else if (n === 11) return 'You have entered 11 digits, but a mobile number has 10. Please remove the extra digit.';
    else return 'You have entered ' + n + ' digits, but a mobile number has 10. Please check it.';
    if (!/^[6-9]/.test(nat)) return 'Indian mobile numbers start with 6, 7, 8 or 9.';
    if (/^(\d)\1{9}$/.test(nat) || FAKE.indexOf(nat) >= 0) return 'That does not look like a real mobile number. Please check it.';
    return '';
  }

  function email(v, optional) {
    v = (v || '').trim();
    if (!v) return optional ? '' : 'Please enter your email address.';
    if (/\s/.test(v)) return "An email address can't have spaces.";
    var at = v.split('@');
    if (at.length < 2) return 'Your email needs an @ sign, like name@gmail.com.';
    if (at.length > 2) return 'An email address can only have one @ sign.';
    var local = at[0], domain = at[1].toLowerCase();
    if (!local) return 'Please type something before the @, like name@gmail.com.';
    if (local.length > 64 || !/^[A-Za-z0-9._%+-]+$/.test(local)) return 'Before the @ you can only use letters, numbers and . _ % + -';
    if (/^\.|\.$|\.\./.test(local)) return 'Please check the dots before the @.';
    if (!domain) return 'Please type the email provider after the @, like gmail.com.';
    if (domain.indexOf('.') < 0) return 'The part after the @ needs an ending like .com or .in.';
    var labels = domain.split('.');
    for (var i = 0; i < labels.length; i++) {
      if (!/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/.test(labels[i])) return 'Please check the part after the @ in your email.';
    }
    if (TYPO_DOMAIN[domain]) return 'Did you mean ' + local + '@' + TYPO_DOMAIN[domain] + '?';
    var tld = labels[labels.length - 1];
    if (TYPO_TLD[tld]) return 'Did you mean ' + local + '@' + labels.slice(0, -1).concat(TYPO_TLD[tld]).join('.') + '?';
    if (!/^[a-z]{2,24}$/.test(tld) || !TLDS[tld]) return '".' + tld + '" does not look like a real email ending. Please check it (for example .com, .in or .org).';
    return '';
  }

  function name(v) {
    v = (v || '').replace(/\s+/g, ' ').trim();
    if (v.length < 2) return 'Please enter your name.';
    if (!/^[\p{L}\p{M}]+(?:[\s.'’-]+[\p{L}\p{M}]+)*\.?$/u.test(v)) return 'Please enter your name using letters only.';
    return '';
  }

  var CKV = { phone: phone, email: email, name: name, badEl: null };

  CKV.formError = function (form) {
    CKV.badEl = null;
    var checks = [
      ['input[name="name"]', name],
      ['input[name="email"]', function (v) { return email(v, !form.querySelector('input[name="email"][required]')); }],
      ['input[type="tel"][name="phone"], input[name="phone"]', phone]
    ];
    for (var i = 0; i < checks.length; i++) {
      var el = form.querySelector(checks[i][0]);
      if (!el || el.type === 'hidden') continue;
      var msg = checks[i][1](el.value);
      if (msg) { CKV.badEl = el; return msg; }
    }
    return '';
  };

  // digits-only phone fields everywhere: sanitise as the visitor types or pastes, flag the problem on blur
  function enhance(root) {
    [].forEach.call((root || document).querySelectorAll('input[name="phone"]'), function (el) {
      if (el.dataset.ckv || el.closest('#wkForm, .wk-form')) return;      // the walk-in form has its own handling
      el.dataset.ckv = '1';
      el.setAttribute('inputmode', 'numeric'); el.setAttribute('autocomplete', 'tel-national');
      el.removeAttribute('pattern'); el.removeAttribute('maxlength'); el.removeAttribute('minlength');
      el.setAttribute('placeholder', 'e.g. 98765 43210');
      el.addEventListener('input', function () {
        var raw = el.value, plus = raw.charAt(0) === '+';
        var clean = raw.replace(/[^\d\s()+\-]/g, '').replace(/(?!^)\+/g, '');
        if (clean.replace(/\D/g, '').length > 15) clean = clean.slice(0, el.value.length - 1);
        if (clean !== raw) el.value = clean;
        el.setCustomValidity(''); el.classList.remove('ckv-bad');
      });
      el.addEventListener('blur', function () {
        var m = el.value ? phone(el.value) : '';
        el.setCustomValidity(m); el.classList.toggle('ckv-bad', !!m);
      });
    });
  }
  CKV.enhance = enhance;
  window.CKV = CKV;
  window.ckPhoneError = phone;
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { enhance(); });
  else enhance();
})();
