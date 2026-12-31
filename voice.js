// 声で書く：話した言葉を、夢の欄に入れる
const button = document.getElementById('voice');
const body   = document.getElementById('body');
const hearing = document.getElementById('hearing');
const Speech = window.SpeechRecognition || window.webkitSpeechRecognition;

if (Speech) {
  const mic = new Speech();
  mic.lang = 'ja-JP';        // 日本語で聞く
  mic.continuous = true;     // 少し黙っても、聞きつづける
  let listening = false;

  // ボタンを押すたびに、始める・止めるを切りかえる
  button.addEventListener('click', function () {
    if (listening) mic.stop(); else mic.start();
  });

   mic.onstart = function () {
    listening = true;
    button.textContent = '止める';
    button.classList.add('on');
    hearing.textContent = '聞いています…';
  };
  mic.onend = function () {
    listening = false;
    button.textContent = '音声入力';
    button.classList.remove('on');
    hearing.textContent = '';
  };

  // 聞き取れた言葉を受け取る（話している途中の言葉も届く）
  mic.interimResults = true;
  mic.onresult = function (e) {
    let now = '';                                        // まだ途中の言葉
    for (let i = e.resultIndex; i < e.results.length; i++) {
          const text = e.results[i][0].transcript.replace(/(?<![A-Za-z0-9])\s+|\s+(?![A-Za-z0-9])/g, '');
      if (e.results[i].isFinal) body.value += text;      // 決まった言葉は、欄に入れる
      else now += text;                                  // 途中の言葉は、下に見せるだけ
    }
    hearing.textContent = now || '聞いています…';
  };

  mic.onerror = function (e) {
    if (e.error === 'not-allowed') alert('マイクが使えません。ブラウザーのマイクの許可を確かめてください。');
  };
} else {
  button.hidden = true;      // 使えないブラウザーでは、ボタンを出さない
}