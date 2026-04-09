/* EndoAware - app.js */
function go(id, el) {
  document.querySelectorAll('section').forEach(s => s.classList.remove('on'));
  document.querySelectorAll('nav a').forEach(a => a.classList.remove('on'));
  document.getElementById(id).classList.add('on');
  if (el) el.classList.add('on');
  window.scrollTo(0, 0);
  if (id === 'quiz' && !qs) startQuiz();
}

document.querySelectorAll('#ck li').forEach(li => {
  li.addEventListener('click', () => {
    li.classList.toggle('on');
    li.querySelector('.box').textContent = li.classList.contains('on') ? '✓' : '';
    ['r-low','r-mid','r-hi'].forEach(r => document.getElementById(r).style.display='none');
  });
});

function runCheck() {
  let score = 0;
  document.querySelectorAll('#ck li').forEach(li => {
    if (li.classList.contains('on')) score += parseInt(li.dataset.w);
  });
  ['r-low','r-mid','r-hi'].forEach(r => document.getElementById(r).style.display='none');
  const id = score <= 2 ? 'r-low' : score <= 6 ? 'r-mid' : 'r-hi';
  document.getElementById(id).style.display = 'block';
}

const qs = false;
const Q = [
  {q:'What fraction of women of reproductive age have endometriosis?',o:['1 in 100','1 in 10','1 in 4','1 in 50'],a:1},
  {q:'What is the gold-standard method to diagnose endometriosis?',o:['Blood test','MRI scan','Laparoscopy','Standard ultrasound'],a:2},
];
let qi=0, sc=0, done=false;

function startQuiz(){ qi=0; sc=0; done=false; renderQ(); }
function renderQ(){
  document.getElementById('pf').style.width=Math.round(qi/Q.length*100)+'%';
  if(qi>=Q.length){ showScore(); return; }
  done=false;
  const q=Q[qi];
  document.getElementById('qbox').innerHTML=`<div class="quiz-q">${qi+1}. ${q.q}</div><div class="quiz-opts">${q.o.map((o,i)=>`<button class="opt" onclick="ans(this,${i})">${o}</button>`).join('')}</div><div class="fb" id="fb"></div>`;
}
function ans(btn,idx){
  if(done)return; done=true;
  const q=Q[qi];
  document.querySelectorAll('.opt').forEach((b,i)=>{ b.disabled=true; if(i===q.a)b.classList.add('ok'); else if(i===idx)b.classList.add('no'); });
  if(idx===q.a){sc++; document.getElementById('fb').textContent='Correct!';}
  else{ document.getElementById('fb').textContent='Not quite — correct answer highlighted.';}
  setTimeout(()=>{qi++;renderQ();},1700);
}
function showScore(){
  document.getElementById('qbox').innerHTML=`<div class="score"><big>${sc}/${Q.length}</big><p>Well done! Keep spreading awareness.</p><button class="main" onclick="qi=0;sc=0;renderQ()">Try again</button></div>`;
}
