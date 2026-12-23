/* Quiz für alle ABs (gleiche Datei in Photovoltaik und Thermische Kraftwerke, Änderungen immer in beiden Repos). Einbinden: <div id="quiz"></div>, dann QUIZ({key:'pv-q1',fragen:[…]}).
   Frage: {id, f:Text, w:Erklärung nach der Antwort, l:[Link,Name]} und dazu eine der drei Arten:
   a:[…]     Auswahl, die ERSTE Antwort ist richtig (wird gemischt)
   bild:n    Teil n in einer Zeichnung antippen; Zeichnung: art:'name' aus quizbild.js (QBILD), ohne art der Zellen-Querschnitt aus zelle.js
   folge:[…] Vorgänge in der richtigen Reihenfolge antippen (Anzeige gemischt), erneuter Klick nimmt die Nummer weg, dann „Prüfen“
   Falsch beantwortete Fragen kommen am Ende noch einmal, bis alle einmal richtig waren. */
function QUIZ(Q){var el=document.getElementById('quiz'),F={},st=null;Q.fragen.forEach(function(q){F[q.id]=q;});
function misch(a){a=a.slice();for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1)),t=a[i];a[i]=a[j];a[j]=t;}return a;}
function sv(){try{localStorage.setItem(Q.key,JSON.stringify(st));}catch(e){}}
function neu(ids){st={alle:ids,rest:misch(ids),gut:[],schwer:[]};sv();frage();}
function knopf(p,t,f,c){var b=document.createElement('button');b.type='button';b.innerHTML=t;b.className=c||'';b.onclick=f;p.appendChild(b);return b;}
function frage(){if(!st.rest.length)return ende();
 var q=F[st.rest[0]],n=st.alle.length,da=n-st.rest.length,wdh=st.schwer.indexOf(q.id)>=0,fertig=false;
 el.innerHTML='<div class="qk"><span>'+da+' von '+n+' geschafft</span><div class="qb"><i style="width:'+da/n*100+'%"></i></div></div><div class="qf">'+(wdh?'<span class="qw">Noch einmal</span> ':'')+q.f+'</div><div class="qa"></div><div class="qr" aria-live="polite"></div>';
 var A=el.children[2],R=el.children[3];
 function werten(ok){fertig=true;st.rest.shift();if(ok){if(!wdh)st.gut.push(q.id);}else{if(!wdh)st.schwer.push(q.id);st.rest.push(q.id);}sv();
  R.className='qr '+(ok?'gut':'falsch');R.innerHTML='<p><b>'+(ok?'Richtig.':'Noch nicht.')+'</b> '+q.w+(ok?'':' <a href="'+q.l[0]+'">Nachlesen in '+q.l[1]+'</a>')+'</p>';
  var b=knopf(R,st.rest.length?'Weiter':'Zum Ergebnis',frage,'qn');b.focus({preventScroll:true});var u=b.getBoundingClientRect().bottom-innerHeight+16;if(u>0)scrollBy({top:u,behavior:'smooth'});}
 if(q.a)misch(q.a).forEach(function(t){knopf(A,t,function(){if(fertig)return;var ok=t==q.a[0];[].forEach.call(A.children,function(b){b.disabled=true;if(b.t==q.a[0])b.classList.add('gut');});if(!ok)this.classList.add('falsch');werten(ok);},'qo').t=t;});
 else if(q.folge){var m=q.folge.length,s=misch(q.folge),N=[];while(s.join()==q.folge.join())s=misch(q.folge);
  /* N[i] = Nummer an Zeile i (0 = keine). Klick setzt die kleinste freie Nummer, erneuter Klick nimmt sie weg. */
  var B=s.map(function(t,i){N[i]=0;return knopf(A,'<span class="qz"></span>'+t,function(){if(fertig)return;var z=0;if(!N[i]){z=1;while(N.indexOf(z)>=0)z++;}N[i]=z;zeig();},'qo');}),pr=knopf(A,'Prüfen',function(){var ok=true;fertig=true;B.forEach(function(b,i){var r=q.folge.indexOf(s[i])+1,g=r==N[i];if(!g)ok=false;b.classList.remove('an');b.classList.add(g?'gut':'falsch');b.firstChild.textContent=r;b.disabled=true;});pr.remove();werten(ok);if(!ok)R.querySelector('b').insertAdjacentHTML('afterend',' Die Nummern zeigen jetzt die richtige Reihenfolge, Rot war falsch.');},'qn');
  function zeig(){B.forEach(function(b,i){b.firstChild.textContent=N[i]||'';b.classList.toggle('an',!!N[i]);b.setAttribute('aria-pressed',!!N[i]);});pr.disabled=N.indexOf(0)>=0;}zeig();}
 else{A.innerHTML='<div class="scr fest qbild">'+(q.art?QBILD[q.art]():PZ.tippbild())+'</div>';var tipp=function(e){var g=e.target.closest('[data-b]');if(!g||fertig)return;if(e.type=='keydown'){if(e.key!='Enter'&&e.key!=' ')return;e.preventDefault();}var ok=+g.dataset.b==q.bild;if(!ok)g.classList.add('falsch');A.querySelector('[data-b="'+q.bild+'"]').classList.add('gut');A.firstChild.classList.add('fertig');werten(ok);};A.onclick=tipp;A.onkeydown=tipp;}
}
function ende(){var n=st.alle.length,g=st.gut.length,s=st.schwer.slice();
 el.innerHTML='<div class="qe"><b>'+g+' von '+n+'</b><span>beim ersten Versuch richtig</span></div>'+(s.length?'<p>Diese Fragen waren noch schwierig:</p><ul>'+s.map(function(i){return '<li>'+F[i].f+' <a href="'+F[i].l[0]+'">'+F[i].l[1]+'</a></li>';}).join('')+'</ul>':'<p>Sie haben alles sofort gewusst.</p>')+'<p class="mut">Tipp: Machen Sie das Quiz morgen und in einer Woche noch einmal. Mit Abstand zu wiederholen hilft mehr als alles an einem Tag.</p><div class="btns"></div>';
 var b=el.lastChild;if(s.length&&s.length<n)knopf(b,'Nur die schwierigen',function(){neu(s);});knopf(b,'Alle Fragen noch einmal',function(){neu(Object.keys(F));},'on');}
try{st=JSON.parse(localStorage.getItem(Q.key));}catch(e){}
/* gespeicherten Stand nur weiterverwenden, wenn es alle Fragen noch gibt */
if(st&&st.alle&&st.rest&&st.gut&&st.schwer&&st.alle.concat(st.rest,st.schwer).every(function(i){return F[i];}))frage();else neu(Object.keys(F));}
