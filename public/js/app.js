/* ===== OWNER CONFIG: edit these ===== */
const CFG={whatsapp:"9888775140"/* digits only, e.g. 628123456789 */};
const $=(s,e=document)=>e.querySelector(s),$$=(s,e=document)=>[...e.querySelectorAll(s)];
const wa=t=>`https://wa.me/${CFG.whatsapp}?text=${encodeURIComponent(t)}`;
/* ===== Trip builder ===== */
let ST=[];
let S={acts:[]},si=0;
function makeInput(id, placeholder, type, value) {
    const input = document.createElement('input');
    input.id = id;
    input.placeholder = placeholder || '';
    input.type = type || 'text';
    input.value = value || '';
    return input;
}

function tripMessage() {
    return `Hi Trippy Planner! My Bali trip:\nFrom: ${S.from||'-'}\nDates: ${S.d1||'-'} to ${S.d2||'-'}\nTravelers: ${S.who||'-'}\nVibe: ${S.vibe||'-'}\nActivities: ${S.acts.join(', ')||'-'}\nStay: ${S.stay||'-'}\nBudget: ${S.bud||'-'}\nName: ${S.name||'-'} | ${S.ph||'-'}`;
}

function bs() {
    const builder = $('#bs');
    if (!builder) return;

    const form = $('#step-form');
    const finish = $('#step-finish');
    if (si >= ST.length) {
        const message = tripMessage();
        form.hidden = true;
        finish.hidden = false;
        $('#trip-summary').textContent = message;
        $('#send-trip').href = wa(message);
        return;
    }

    form.hidden = false;
    finish.hidden = true;
    const step = ST[si];
    const key = step[1];
    $('#step-progress').style.width = `${si / ST.length * 100}%`;
    $('#step-count').textContent = `Step ${si + 1} of ${ST.length}`;
    $('#step-title').textContent = step[0];
    $('#step-back').hidden = si === 0;
    $('#step-next').textContent = si === ST.length - 1 ? 'Finish' : 'Next';

    const fields = $('#step-fields');
    fields.replaceChildren();
    if (key === 'from') {
        fields.append(makeInput('f', 'Your city', 'text', S.from));
    } else if (key === 'dates') {
        fields.append(makeInput('d1', '', 'date', S.d1));
        fields.append(makeInput('d2', '', 'date', S.d2));
    } else if (key === 'contact') {
        fields.append(makeInput('nm', 'Name', 'text', S.name));
        fields.append(makeInput('ph', 'WhatsApp number or email', 'text', S.ph));
    } else {
        step[2].forEach(option => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'chip';
            chip.textContent = option;
            if ((step[3] && S.acts.includes(option)) || (!step[3] && S[key] === option)) chip.classList.add('on');
            chip.addEventListener('click', () => {
                if (step[3]) {
                    S.acts = S.acts.includes(option) ? S.acts.filter(item => item !== option) : [...S.acts, option];
                    chip.classList.toggle('on', S.acts.includes(option));
                } else {
                    S[key] = option;
                    $$('.chip', fields).forEach(item => item.classList.toggle('on', item === chip));
                }
            });
            fields.append(chip);
        });
    }
}

/* ===== Interactions ===== */
function init(){
 $$('#nl a').forEach(a=>a.classList.toggle('on',a.dataset.page===$('#app').dataset.page));
 const io=new IntersectionObserver(e=>e.forEach(x=>x.isIntersecting&&x.target.classList.add('in')),{threshold:.12});$$('.rv').forEach(e=>io.observe(e));
 $$('.vb').forEach(v=>v.onclick=v.onmouseenter=()=>{$$('.vb').forEach(x=>x.classList.toggle('on',x==v))});
 const dp=$('#dp');
 if (dp) {
     const updatePanel = (button, place) => {
         const title = button.dataset.title;
         const location = button.dataset.i;
         $$('.rg').forEach(region => region.classList.toggle('on', region.dataset.i === location));
         dp.style.background = button.dataset.gradient;
         $('#dp-region').textContent = place ? $$('.rg').find(region => region.dataset.i === location)?.dataset.title || '' : title;
         $('#dp-title').textContent = title;
         $('#dp-description').textContent = button.dataset.description;
         const chips = JSON.parse(button.dataset.chips || '[]');
         const list = $('#dp-chips');
         list.replaceChildren();
         chips.forEach(label => {
             const chip = document.createElement('span');
             chip.className = 'chip';
             chip.textContent = label;
             list.append(chip);
         });
         const actions = $('#dp-actions');
         actions.hidden = !place;
         if (place) $('#dp-ask').href = wa(`Hi Trippy Planner! I’d like to include ${title} (${$('#dp-region').textContent}) in my Bali trip.`);
     };
     $$('.rg').forEach(button => {
         button.addEventListener('mouseenter', () => updatePanel(button, false));
         button.addEventListener('click', () => updatePanel(button, false));
     });
     $$('.ln').forEach(button => {
         button.addEventListener('click', () => {
             $$('.ln').forEach(place => place.classList.toggle('on', place === button));
             updatePanel(button, true);
         });
     });
     const firstRegion = $('.rg');
     if (firstRegion) updatePanel(firstRegion, false);
 }
 $('.ar') && $$('.ar').forEach(item => item.addEventListener('click', () => item.classList.toggle('on')));
 const ps=$('#pass');if(ps&&matchMedia('(hover:hover)').matches)ps.parentElement.onmousemove=e=>{const r=ps.getBoundingClientRect(),x=(e.clientX-r.left)/r.width-.5,y=(e.clientY-r.top)/r.height-.5;ps.style.transform=`perspective(700px) rotateY(${x*14}deg) rotateX(${-y*14}deg)`};
 if($('#bs')){ST=JSON.parse($('#step-fields').dataset.steps);bs();$('#step-next').onclick=()=>{const key=ST[si]?.[1];if(key==='from')S.from=$('#f').value;if(key==='dates'){S.d1=$('#d1').value;S.d2=$('#d2').value}if(key==='contact'){S.name=$('#nm').value;S.ph=$('#ph').value}si++;bs()};$('#step-back').onclick=()=>{si=Math.max(0,si-1);bs()};$('#step-reset').onclick=()=>{S={acts:[]};si=0;bs()}}const cs=$('#cs');if(cs)cs.onclick=()=>{const n=$('#cn').value.trim(),m=$('#cm').value.trim();if(!n||!m){$('#ce').textContent='Please add your name and a short message.';return}open(wa(`Hi! I’m ${n}. ${m}`),'_blank')};
 const t=[...$$('.trk i')];if(t.length){let i=0;clearInterval(window._t);window._t=setInterval(()=>{i=(i+1)%3;t.forEach((x,j)=>x.classList.toggle('a',j==i))},1800)}
 $$('.btn').forEach(b=>{b.onmousemove=e=>{if(!matchMedia('(hover:hover)').matches)return;const r=b.getBoundingClientRect();b.style.transform=`translate(${(e.clientX-r.left-r.width/2)*.2}px,${(e.clientY-r.top-r.height/2)*.3}px)`};b.onmouseleave=()=>b.style.transform=''});
 sc()}
let tk=0;function sc(){const d=document.documentElement;$('#bar').style.width=scrollY/(d.scrollHeight-innerHeight||1)*100+'%';
 const j=$('#jr');if(!j)return;const r=j.getBoundingClientRect(),p=Math.min(1,Math.max(0,-r.top/(r.height-innerHeight)));
 $('#lb').style.opacity=p;const z=(a,b)=>Math.min(1,Math.max(0,(p-a)/(b-a))),ph=$('#ph');
 ph.style.opacity=z(.55,.85);ph.style.filter=`blur(${(1-z(.55,.95))*14}px)`;ph.style.transform=`scale(${1.15-z(.55,1)*.15})`;$$('.cl').forEach(c=>c.style.opacity=.8*(1-z(.5,.8)));
 
 $('#jp').style.left=5+p*85+'%';$('#jp').style.top=50-Math.sin(p*3.1)*8+'%';$('#rp').style.strokeDashoffset=1-p;
 ['c1','c2','c3'].forEach((c,i)=>$('#'+c).style.transform=`translateX(${-p*(200+i*120)}px)`);
 const e=$('#je'),h=$('#jh'),s=$('#js');if(p<.33){e.textContent='Boarding · TP 001';h.textContent='Your routine called. You didn’t answer.';s.textContent=''}else if(p<.66){e.textContent='Take off · INDIA ✈ BALI';h.textContent='Wheels up. Cloud nine.';s.textContent='DPS · Gate to paradise'}else{e.textContent='ARRIVED — BALI, INDONESIA';h.textContent='Welcome to the other side of your everyday.';s.textContent='Palms, ocean, villas and sunset.'}}
addEventListener('scroll',()=>{cancelAnimationFrame(tk);tk=requestAnimationFrame(sc)},{passive:true});
$('#mb').onclick=()=>$('#nl').classList.toggle('open');
$('#wa').href=wa('Hi Trippy Planner! I’d like to plan a Bali trip.');
if(matchMedia('(hover:hover)').matches&&!matchMedia('(prefers-reduced-motion:reduce)').matches){const c=$('#cur');c.style.display='block';addEventListener('mousemove',e=>c.style.transform=`translate(${e.clientX-7}px,${e.clientY-7}px)`)}
init();
