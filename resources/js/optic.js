// Лупа без зовнішніх бібліотек. Одиниця довжини — зовнішній радіус оправи.
// Обертання профілю навколо осі утворює кільце, опуклу лінзу чи руків’я.
function buildLens() {
    const vertices = [], triangles = [];
    function lathe(profile, material, handle = false) {
        const count = handle ? 60 : 144;
        const offset = vertices.length / 7;
        profile.forEach(([r,z], j) => {
            const [r0,z0] = profile[Math.max(0,j-1)];
            const [r1,z1] = profile[Math.min(j+1, profile.length-1)];
            const length = Math.hypot(z1-z0, r1-r0);
            const nr = (z1-z0)/length, nz = (r0-r1)/length;
            for (let i = 0; i <= count; i++) {
                const angle = 2*Math.PI*i/count, x = Math.cos(angle), y = Math.sin(angle);
                if (handle) vertices.push(z, r*y, -r*x, nz, nr*y, -nr*x, material);
                else vertices.push(r*x, r*y, z, nr*x, nr*y, nz, material);
                if (i && j) {
                    const a = offset + (count+1)*j+i, b = a-count-1;
                    triangles.push(a-1,b-1,b, b,a,a-1);
                }
            }
        });
    }
    // Синя оправа зі світлими обідками.
    lathe([[1,-.06],[1,.028],[.999,.06],[.995,.08],[.984,.094],[.97,.1],[.953,.103],
        [.922,.103],[.907,.1],[.896,.089],[.888,.07],[.888,.051],[.888,-.051],[.888,-.07],
        [.896,-.089],[.907,-.1],[.922,-.103],[.953,-.103],[.97,-.1],[.984,-.094],
        [.995,-.08],[.999,-.06],[1,-.028]],0);
    for (let side of [-1,1]) {
        lathe([[.923,side*.101],[.92,side*.106],[.913,side*.107],[.908,side*.10]],1);
        lathe([[1.001,side*.03],[1.002,side*.039],[1.001,side*.048]],1);
    }
    // Ручка та металева муфта.
    lathe([[.088,.96],[.09,1],[.086,1.035],[.09,1.09],[.117,1.13],[.117,1.2]],1,true);
    lathe([[.11,1.128],[.123,1.13],[.128,1.15],[.128,1.22],[.12,1.226]],0,true);
    lathe([[.112,1.198],[.134,1.214],[.144,1.237],[.145,1.26],[.145,1.88],[.144,1.92],
        [.138,1.961],[.12,1.996],[.096,2.017],[.062,2.03],[0,2.04]],0,true);
    for (let z of [1.19,1.22,1.28,1.9]) {
        const r = z < 1.21 ? .129 : .146;
        lathe([[r-.01,z-.013],[r,z-.009],[r+.002,z],[r,z+.009],[r-.01,z+.013]],1,true);
    }
    // Дві симетричні поверхні скла, видимі з обох боків.
    for (const side of [-1,1]) {
        const section = [];
        for (let i=0;i<=32;i++) {
            const r=.892*i/32;
            section.push([r,side*(.153-.135*r*r)]);
        }
        lathe(section,2);
    }
    return {vertices:new Float32Array(vertices), triangles:new Uint16Array(triangles)};
}

const vertexCode = `
attribute vec3 point, normal;
attribute float material;
uniform vec3 pose;
varying vec3 N, P;
varying float surface, radius;
mat2 spin(float a) { return mat2(cos(a),sin(a),-sin(a),cos(a)); }
vec3 orient(vec3 p) {
    p.xy=spin(pose.z)*p.xy;
    p.xz=spin(pose.x)*p.xz;
    p.yz=spin(pose.y)*p.yz;
    return p;
}
void main() {
    N=orient(normal); P=orient(point);
    radius=length(point.xy)/.89;
    surface=material;
    gl_Position=vec4(P.xy/2.3,-P.z*.35,1.);
}`;

const fragmentCode = `
precision highp float;
uniform sampler2D day,night,dawn;
uniform vec4 frame0,frame1,frame2;
uniform vec3 weights;
uniform float shine;
varying vec3 N,P;
varying float surface,radius;
float spot(float v,float width) { return exp(-v*v/(width*width)); }

// Колір середовища у відбитому промені. Світлі смуги імітують софтбокси.
vec3 metal(vec3 ray, vec3 n) {
    float h = ray.y+.16*ray.x;
    float sky = smoothstep(-.08,.38,h);
    float stripe = .73*spot(h+.36,.10)+.92*spot(h-.76,.19);
    stripe += .8*spot(ray.x+.79,.067)+.57*spot(ray.x-.65,.12)+.89*spot(h+.82,.085);
    vec3 silver=vec3(.029,.075,.16)+vec3(.37,.54,.72)*sky;
    silver += vec3(.47,.64,.84)*spot(h+.52,.27);
    vec3 color=vec3(.013,.053,.29)+vec3(.02,.24,.70)*sky;
    color+=vec3(.005,.22,.55)*spot(h+.55,.26);
    color+=vec3(.18,.02,.29)*weights.y+vec3(.43,.045,.025)*weights.z;
    if(surface>.5) color=silver;
    float edge = pow(1.-clamp(abs(n.z),0.,1.),3.);
    color+=vec3(.12,.52,.78)*edge+.09*shine;
    return color+vec3(.63,.91,1.)*(stripe+.45*pow(max(ray.z,0.),34.));
}

vec3 throughGlass(vec2 uv) {
    // Координати за лінзою відповідають видимому фрагменту кожного пейзажу.
    vec3 bg = texture2D(day,frame0.xy+uv*frame0.zw).rgb*weights.x;
    bg += texture2D(night,frame1.xy+uv*frame1.zw).rgb*weights.y;
    bg += texture2D(dawn,frame2.xy+uv*frame2.zw).rgb*weights.z;
    return bg;
}
void main() {
    vec3 n=normalize(N);
    if(n.z<0.) n=-n;
    vec3 ray=reflect(vec3(0.,0.,-1.),n);
    vec3 col;
    if (surface<1.5) {
        col=metal(ray,n);
    } else {
        // Скло сильніше збільшує центр, уздовж країв видно заломлення і полиск.
        float r=clamp(radius,0.,1.);
        vec2 uv=P.xy*(.665+.096*r*r+.067*pow(r,14.))-.046*n.xy;
        col=throughGlass(uv);
        col=(col-.45)*1.09+.45;
        float rim=pow(r,10.);
        float fresnel=pow(1.-abs(n.z),4.);
        col=mix(col,vec3(.23,.70,1.),.045+rim*.24);
        col=mix(col,metal(ray,n),fresnel*.84);
        vec2 q=normalize(P.xy+vec2(.00001));
        float light=max(dot(q,normalize(vec2(-.67+.24*shine,.73))),0.);
        float arc=spot(r-.85+.055*light,.045)*pow(light,9.);
        col+=vec3(.71,.96,1.)*(.24*rim+.32*arc+.14*pow(light,5.)*smoothstep(.15,.9,r));
        col+=vec3(.4,.78,1.)*spot(r-.95,.021)*max(-q.y,0.);
        col+=vec3(.94,.99,1.)*spot(P.x-.42*P.y+1.28-2.58*shine,.13)*.16;
    }
    gl_FragColor=vec4(col,1.);
}`;

// Якщо драйвер не надає WebGL, лишається CSS-версія лупи.
export function createOptic(canvas, photos) {
    const gl = canvas.getContext('webgl', {alpha:true,antialias:true,depth:true});
    if (!gl) return null;
    function compile(type, code) {
        const shader=gl.createShader(type);
        gl.shaderSource(shader,code);
        gl.compileShader(shader);
        if(!gl.getShaderParameter(shader,gl.COMPILE_STATUS)) throw Error(gl.getShaderInfoLog(shader));
        return shader;
    }
    const program=gl.createProgram();
    gl.attachShader(program,compile(gl.VERTEX_SHADER,vertexCode));
    gl.attachShader(program,compile(gl.FRAGMENT_SHADER,fragmentCode));
    gl.linkProgram(program);
    if(!gl.getProgramParameter(program,gl.LINK_STATUS)) throw Error(gl.getProgramInfoLog(program));
    gl.useProgram(program);
    const model=buildLens();
    function buffer(type,data) {
        gl.bindBuffer(type,gl.createBuffer());
        gl.bufferData(type,data,gl.STATIC_DRAW);
    }
    buffer(gl.ARRAY_BUFFER,model.vertices);
    buffer(gl.ELEMENT_ARRAY_BUFFER,model.triangles);
    for(const [name,size,index] of [['point',3,0],['normal',3,3],['material',1,6]]) {
        const a=gl.getAttribLocation(program,name);
        gl.enableVertexAttribArray(a);
        gl.vertexAttribPointer(a,size,gl.FLOAT,false,28,index*4);
    }
    const uniform=name=>gl.getUniformLocation(program,name);
    const frames=photos.map((img,i)=>{
        gl.activeTexture(gl.TEXTURE0+i);
        gl.bindTexture(gl.TEXTURE_2D,gl.createTexture());
        for (const wrap of [gl.TEXTURE_WRAP_S, gl.TEXTURE_WRAP_T]) {
            gl.texParameteri(gl.TEXTURE_2D,wrap,gl.CLAMP_TO_EDGE);
        }
        gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
        gl.texImage2D(gl.TEXTURE_2D,0,gl.RGBA,gl.RGBA,gl.UNSIGNED_BYTE,img);
        gl.uniform1i(uniform(['day','night','dawn'][i]),i);
        return uniform('frame'+i);
    });
    const pose=uniform('pose'),weights=uniform('weights'),shine=uniform('shine');
    gl.enable(gl.DEPTH_TEST);
    let bounds=[];
    return {
        resize(width,height,radius) {
            const side=Math.min(1792,Math.round(4.6*radius*Math.min(devicePixelRatio,1.55)));
            if (canvas.width!==side || canvas.height!==side) canvas.width=canvas.height=side;
            gl.viewport(0,0,side,side);
            bounds=photos.map(img=>{
                const scale=Math.max(width/img.naturalWidth,height/img.naturalHeight);
                const w=scale*img.naturalWidth,h=scale*img.naturalHeight;
                const [x,y]=getComputedStyle(img).objectPosition.split(' ').map(v=>parseFloat(v)/100);
                return {w,h,dx:(w-width)*x,dy:(h-height)*y};
            });
        },
        draw(x,y,r,rotation,mix,glow) {
            gl.clear(gl.COLOR_BUFFER_BIT|gl.DEPTH_BUFFER_BIT);
            gl.uniform3fv(pose,rotation);
            gl.uniform3fv(weights,mix);
            gl.uniform1f(shine,glow);
            bounds.forEach(({dx,dy,w,h},i)=>gl.uniform4f(frames[i],(dx+x)/w,(dy+y)/h,r/w,-r/h));
            gl.drawElements(gl.TRIANGLES,model.triangles.length,gl.UNSIGNED_SHORT,0);
        }
    };
}
