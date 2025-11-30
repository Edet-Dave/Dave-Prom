const API_BASE = "";
const state ={
    class: null,
    subjects: [],
    user: {id: null, name: "Student"},
    continueLesson: null,
    coins: 0

};

document.addEventListener('DOMContentLoaded', () =>
{
    initOnboarding();
    initNav();
    loadSubjectsList();
    registerServiceWorker();
});

function initOnboarding(){
    const Onboarding = byId('onboarding');
    const main = byId('main');
    const startBtn = byId('startBtn');
    startBtn.addEventListener('click', () => {state.class = byId('classSelect').value;
    const selected = Array.from(byId('subjectSelect').selectedOptions).map(o=>o.value);
    if(selected.length === 0){alert('Pick at leat 1 subject');
    return; }
    state.subjects = selected;
    onboarding.classList.add('hidden');
    main.classList.remove('hidden');
    showScreen('home');
    loadDailyQuest();
    loadProgress();
 });
}

function byId(id){ return document.getElementById(id) }
function initNav(){
    document.querySelectorAll('.nav-btn').forEach(btn=>{btn=>{btn.addEventListener('click', e=>{
        const s = e.currentTarget.dataset.screen;
        showScreen(s);
        document.querySelectorAll('.nav-btn').forEach(b=>b.classList.remove('active'));
        e.currentTarget.classList.add('active');
    });
}});

byId('learnBtn').addEventListener('click', ()=>showScreen('learn'));
byId('practiceBtn').addEventListener('click', ()=> showScreen('practice'));
byId('gamifyBtn').addEventListener('click', ()=>showScreen('gamification'));
byId('drawerBtn').addEventListener('click', ()=>byId('drawer').classList.add('hiddden'));
}

function showScreen(name){
    document.querySelectorAll('.screen').forEach(s=>s.classList.add('hidden'));
    const el = byId(name);
    if(el) el.classList.remove('hidden');
}

async function loadSubjectsList() {
    const fallback = ['Mathematics', 'English', 'Physics', 'Chemistry', 'Biology', 'Economics', 'Accounting', 'Government'];
    try{
        const res = await
        fetch(API_BASE+'?action=getSubjects');
        const data = await res.json();
        populateSubjects(data.subjects || fallback);
    }catch(err){
        populateSubjects(fallback);
    }
    
}

function populateSubjects(list){
    const sel = byId('subjectSelect');
    sel.innerHTML = '';
    list.forEach(s=>{
        const opt = document.createElement('option');
        opt.value=s; opt.text=s;
        sel.appendChild(opt);
    });

    const container = byId('subjectsList');
    container.innerHTML = '';
    list.forEach(s=>{
        const item = document.createElement('div');
        item.className='item';
        item.innerHTML = <div>${s}</div>,<button class="btn" onclick = "openSubjects('${encodeURIComponent(s)}')">Open</button>;
        // item.innerHTML = <div>${s}</div>;
        // item.innerHTML = <button class="btn" onclick = "openSubjects('${encodeURIComponent(s)}')">Open</button>;
        // container.appendChild(item);
    });
}

function openSubjects(name){
    const decoded = decodeURIComponent(name);
    byId('topicsTitle').innerText = decoded +' - Topics';
    showScreen('topics');

    fetch(API_BASE+'? action=getTopics&subject='+encodeURIComponent(decocoded))
    .then(r=>r.json())
    .then(json=>{
        const arr = json.toppics || ['Topic 1', 'Topic 2', 'Topic 3'];
        const list = byId('topicsList');
        list.innerHTML='';
        arr.forEach(t=>{
            const el = document.createElement('div');
            el.className='item';
            el.innerHTML = <div>${t}</div>,<button class="btn" onclick = "openLesson('${encodeURIComponent(decoded)}','${encodeURIComponent(t)}')">View</button>;
            // el.innerHTML = <button class="btn" onclick = "openLesson('${encodeURIComponent(decoded)}','${encodeURIComponent(t)}')">View</button>;
            // list.appendChild(el);
        });
    }).catch(e=>{
        populateFallbackTopics(decoded);
    });
}

function
populateFallbackTopics($subject){
    const arr=['Intro','Example Problems','Summary'];
    const list = byId('topicsList');
    list.innerHTML='';
    arr.forEach(t=>{
        const el = document.createElement('div');
        el.className='item';
        el.innerHTML= <div>${t}</div>,<button class="btn" onclick = "openLesson('${encodeURIComponent(subject)}','${encodeURIComponent(t)}')">View</button>;
        // el.innerHTML = <button class="btn" onclick = "openLesson('${encodeURIComponent(subject)}','${encodeURIComponent(t)}')">View</button>;
        list.appendChild(el);
    });
}
function openLesson(subject,topic){
    const s= decodeURIComponent(subject), t = decodeURIComponent(topic);
    showScreen('lesson');
    byId('lessonContent').innerHTML = <p>Loading lesson for <strong>${t}</strong>...</p>;
    fetch(API_BASE+`?action=getLesson&subject=${encodeURIComponent(s)}&topic=$(encodeURIComponent(t)}`).then(json=>{byId('lessonContent').innerHTML=json.lesson || <p>Example content for ${t}. Add videos & examples here. </p>;
state.continueLesson = {subject:s,topic:t};
byId("continueCard").innerText = ${s} - ${t};
// byId("continueCard").innerText = $,{s} - $,{t};

}).catch(e=>{
    byId('lessonContent').innerHTML = <p>Offline / Example content for ${t}. You can download this topic for online use.</p>;
});
}

function loadDailyQuest(){
    fetch(API_BASE+'?action=getDailyQuest').then(r=>r.json()).then(json=>{byId('dailyQuest').innerHTML = <strong>${json.title || 'Practice 10 MCQs' }</strong>,<p>${json.desc|| 'Build your streak. '}</p>,<button class = "btn primary" onclick="startQuest()">Start</button>;

    byId('coinCount').innerText=json.coins || 0;
    state.coins = json.coins||0;
}).catch(e=>{
    byId('dailyQuest').innerHTML = <strong> Practice 10 MCQs</strong>,<p>Offline Quest</p>,<button class="btn primary" onclick="startQuest()">Start</button>
});
}

function startQuest(){
    alert('Quest started - this opens a demo practice quiz.');
    showScreen('practice');
    byId('quizArea').innerHTML = <p>Quiz: 1 / 5</p>,<p>Demo Correct Answer:  <button class="btn" onclick="completeQuest()">Mark correct</button></p>;
}

function completeQuest(){
    state.coins += 5;
    byId('coinCount').innerText = state.coins;
    fetch(API_BASE, {
        method
    })
}
