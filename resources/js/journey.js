import { createOptic } from './optic.js';

const clamp = n => Math.min(1,Math.max(n,0));
const ease = n => n*n*(3-2*n);
const range = (start,end,x) => ease(clamp((x-start)/(end-start)));
const lerp = (a,b,t) => a+(b-a)*t;

// Прокручування залишається звичайним. Лише верхня частина сторінки має три сцени.
export function startJourney(track, reduced) {
    const get = s => track.querySelector(s);
    const stage=get('.stage'), sky=get('.landscape'), glass=get('.optic'), canvas=get('canvas');
    const photos=[...track.querySelectorAll('.landscape img')];
    const scenes=[...track.querySelectorAll('.scene')];
    const bar=get('.playbar'), back=get('[data-back]'), forward=get('[data-forward]');
    const dark = () => document.documentElement.classList.contains('dark');
    const title=['Пошукові системи','Як виникає індекс','Від запиту до відповіді'];
    const narrow=matchMedia('(max-width:767px)');
    let lens=null, size, run=0, target=0, current=-1, timeline=0, from=0, since=0;
    let frame=0, last=0, start=0, inView=true;
    let x=0,y=0, aimX=0,aimY=0;
    function schedule() {
        if (!frame && inView) frame=requestAnimationFrame(draw);
    }
    function change(next) {
        if (next===target) return;
        target=next;
        from=timeline;
        since=performance.now();
        schedule();
    }
    function controls(i) {
        if(i===current) return;
        current=i;
        stage.dataset.current=i;
        scenes.forEach((el,j)=>{
            if(j!==i && el.contains(document.activeElement)) forward.focus({preventScroll:true});
            el.inert=i!==j;
            el.setAttribute('aria-hidden',String(i!==j));
        });
        get('.meter strong').textContent='0'+(i+1);
        get('.sr-only').textContent=(i+1)+' з 3. '+title[i];
        back.setAttribute('aria-disabled',String(!i));
        forward.setAttribute('aria-label',i===2?'Перейти до найближчих занять':'Наступна сцена');
        get('.down span').textContent=i===2?'До занять':run?'Гортайте вниз':'Далі';
    }
    function onScroll() {
        if (!run) return;
        const part=(size.header-track.getBoundingClientRect().top)/run;
        // Невеликий проміжок між порогами запобігає мерехтінню на межі сцен.
        const threshold = target === 0 ? 0.225 : 0.19;
        const finish = target === 2 ? 0.635 : 0.67;
        change(part<threshold?0:part<finish?1:2);
    }
    function measure() {
        const w=sky.clientWidth,h=sky.clientHeight, mobile=narrow.matches;
        const header=document.querySelector('.mast').offsetHeight;
        const r=mobile ? Math.min(w*.268,h*.285) : Math.min(w*.148,h*.29,300);
        // Центр лінзи на світанку збігається з вершиною.
        const wide=Math.max(w,h*1838/856);
        const tall=wide*856/1838;
        const peak=Math.max(.735*wide-(wide-w),Math.min(.735*wide,w*(mobile ? 0.46 : 0.717)));
        size={w,h,r,header,mobile,peak,altitude:h/2-.017*tall};
        glass.style.setProperty('--radius',r+'px');
        const canPin=!reduced.matches && stage.offsetHeight+header<=window.innerHeight+2;
        track.classList.toggle('pinned',canPin);
        run=canPin?track.offsetHeight-stage.offsetHeight:0;
        // Зберігаємо вершину в об’єктиві при кожному співвідношенні сторін.
        photos.forEach((img,i)=>{
            const crop=h*(img.naturalWidth/img.naturalHeight || 2.15)-w;
            const focus=i===1 ? 0.217 : 0.735;
            const where=mobile?(i===1 ? 0.54 : 0.46):(i===1 ? 0.282 : 0.717);
            const pos=crop>0?clamp((focus*(w+crop)-where*w)/crop):focus;
            img.style.objectPosition=(pos*100)+'% 50%';
        });
        lens?.resize(w,h,r);
        if(run) onScroll();
        else if(reduced.matches) timeline=target;
        current=-1;
        schedule();
    }
    function step(delta) {
        const next=target+delta;
        if(next<0) return;
        const behavior=reduced.matches?'instant':'smooth';
        if(next>2) {
            document.querySelector('#lessons').scrollIntoView({behavior});
        } else if(run) {
            const top=scrollY+track.getBoundingClientRect().top-size.header;
            window.scrollTo({top:top+run*[0,.44,.81][next],behavior});
        } else change(next);
    }
    back.addEventListener('click',()=>step(-1));
    forward.addEventListener('click',()=>step(1));
    get('.down').addEventListener('click',()=>step(1));
    bar.addEventListener('keydown',e=>{
        if(e.key==='ArrowRight') step(1);
        if(e.key==='ArrowLeft') step(-1);
    });
    // Лупа м’яко реагує на вказівник. Дотики не перехоплюємо.
    stage.addEventListener('pointermove',e=>{
        if (e.pointerType!=='mouse' || reduced.matches || size.mobile) return;
        const b=stage.getBoundingClientRect();
        aimX=2*(e.clientX-b.left)/b.width-1;
        aimY=2*(e.clientY-b.top)/b.height-1;
        schedule();
    });
    stage.addEventListener('pointerleave',()=>{aimX=aimY=0;schedule()});

    function draw(now) {
        frame=0;
        const {w,h,r,mobile}=size, still=reduced.matches;
        const dt=Math.min(64,now-last);
        last=now;
        const t=still?1:clamp((now-since)/Math.max(820,990*Math.abs(target-from)));
        timeline=lerp(from,target,ease(t));
        const pos=timeline;
        const i=Math.round(pos);
        controls(i);
        const focus = still || !start ? 1:range(0,1350,now-start);
        const pointer=still?1:1-Math.exp(-dt/104);
        x=lerp(x,still?0:aimX,pointer);
        y=lerp(y,still?0:aimY,pointer);

        // Прозорість світла, нічного неба та світанку.
        const a=range(.12,.85,pos),b=range(1.16,1.88,pos);
        const night=a-b;
        photos[1].style.opacity=a;
        photos[2].style.opacity=b;
        sky.style.setProperty('--day',1-night);
        sky.style.setProperty('--dawn',b);
        if(mobile) {
            const rgb=dark()?[9,23,45]:[234,245,255].map((v,j)=>
                Math.round(v*(1-a)+[8,17,53][j]*night+[255,232,213][j]*b));
            const c='rgb('+rgb.join(',')+')';
            stage.style.backgroundColor=c;
            sky.style.setProperty('--sky',c);
        }
        if(!mobile) {
            stage.style.removeProperty('background-color');
            sky.style.removeProperty('--sky');
        }
        scenes.forEach((el,j)=>{
            const d=pos-j;
            el.style.opacity=1-range(.10,.48,Math.abs(d));
            el.style.transform='translateY('+(-72*d)+'px)';
        });
        get('.meter i').style.transform='scaleX('+((pos+1)/3)+')';

        // Камера наближається під час повороту. Відлік у радіанах.
        const swing=Math.sin(pos*Math.PI);
        const across=(1-Math.cos(pos*Math.PI))*.5;
        const travel=mobile ? 0.46 : 0.717;
        const scale=1+(mobile ? 0.14 : 0.27)*swing*swing+.4*(1-focus)-.075*b;
        const radius=r*scale;
        const shift=mobile?0:1-b;
        const cx=lerp(w*lerp(travel,1-travel,across),size.peak,b)+x*r*.095*shift+r*.81*(1-focus);
        const cy=lerp(h*(mobile ? 0.438 : 0.427),size.altitude,b)-r*.048*swing*swing+y*r*.057*shift+r*.27*(1-focus);
        const yaw=Math.PI*pos-.27+.41*night+.31*b+.19*x*shift-1.16*(1-focus);
        const pitch=.11*Math.cos(pos*Math.PI)-.04*swing-.10*y*shift;
        const roll=-.665+.18*swing*swing+.23*(1-focus)+.056*b;
        glass.style.transform='translate(-50%,-50%) translate3d('+cx+'px,'+cy+'px,0) scale('+scale+')';
        if(lens) {
            lens.draw(cx,cy,radius,[yaw,pitch,roll],[1-a,night,b],(focus+pos)%1);
        } else {
            get('.simple-glass').style.transform='perspective(900px) rotateY('+yaw+'rad)';
        }
        const glint=get('.glint');
        glint.style.opacity=(1-Math.abs(swing))*(.73+.25*Math.sin(6*focus))*focus;
        glint.style.transform='translate(-50%,-50%) rotate('+(focus+pos)*90+'deg)';
        get('.network').style.opacity=range(.68,.91,night);
        get('.network path').style.strokeDashoffset=1-range(.7,.998,1-Math.abs(pos-1));
        const reveal=range(.83,.996,b);
        get('.peak').style.opacity=reveal;
        get('.peak').style.transform='translate(-50%,-100%) translateY('+((1-reveal)*13)+'px)';
        if(t<1 || focus<1 || (!still && (Math.abs(x-aimX)+Math.abs(y-aimY)>.002))) schedule();
    }
    function setup3D() {
        try {
            lens=createOptic(canvas,photos);
            if(lens) {
                glass.classList.add('three-d');
                if(!scrollY && !reduced.matches) start=performance.now();
            }
        } catch(e) {
            console.warn('Спрощена графіка SearchHub',e);
        }
        measure();
    }
    canvas.addEventListener('webglcontextlost',e=>{
        e.preventDefault();lens=null;glass.classList.remove('three-d');schedule();
    });
    canvas.addEventListener('webglcontextrestored',setup3D);
    track.classList.add('ready');
    measure();
    window.addEventListener('scroll',onScroll,{passive:true});
    window.addEventListener('resize',measure);
    reduced.addEventListener('change',measure);
    document.querySelector('#theme-toggle').addEventListener('click',schedule);
    if('IntersectionObserver' in window) {
        new IntersectionObserver(([entry])=>{
            inView=entry.isIntersecting;
            if(inView) schedule();
        }).observe(stage);
    }
    Promise.all(photos.map(img=>img.decode())).then(setup3D).catch(()=>measure());
}
