// 声で書く：話した言葉を、夢の欄に入れる
const button = document.getElementById('voice');
const body   = document.getElementById('body');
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

  mic.onstart = function () { listening = true;  button.textContent = '止める'; };
  mic.onend   = function () { listening = false; button.textContent = '声で書く'; };

  // 言葉が聞き取れたら、欄のうしろに足す
  mic.onresult = function (e) {
    for (let i = e.resultIndex; i < e.results.length; i++) {
      if (e.results[i].isFinal) body.value += e.results[i][0].transcript;
    }
  };

  mic.onerror = function (e) {
    if (e.error === 'not-allowed') alert('マイクが使えません。ブラウザーのマイクの許可を確かめてください。');
  };
} else {
  button.hidden = true;      // 使えないブラウザーでは、ボタンを出さない
}