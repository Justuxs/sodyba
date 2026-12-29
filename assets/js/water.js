// Refracted reflections respond to a short history of pointer positions.
// Leave the photograph visible when WebGL is unavailable.
(()=>{
  const canvas=$('.landscape canvas'),image=$('.scene');
  const gl=canvas.getContext('webgl',{alpha:false,antialias:false});
  if(!gl)return;
  const program=gl.createProgram();
  function shader(type,source){
    const s=gl.createShader(type);
    gl.shaderSource(s,source);
    gl.compileShader(s);
    gl.attachShader(program,s);
  }
  shader(gl.VERTEX_SHADER,`
    attribute vec2 position;
    varying vec2 uv;
    void main(){uv=vec2(.5)+position*vec2(.5,-.5);gl_Position=vec4(position,0.,1.);}`);
  shader(gl.FRAGMENT_SHADER,`
    precision highp float;
    varying vec2 uv;
    uniform sampler2D photo;
    uniform vec2 crop,align;
    uniform float aspect,clock;
    uniform vec3 drops[6];
    uniform vec2 pointer;
    // Curved edges refract the landscape. The highlights follow the surface normal.
    void bead(inout vec2 p,inout float shine,vec2 center,float size,float speed){
      center+=vec2(sin(clock*.36+speed),cos(clock*.59+speed))*.014+pointer*.055*speed;
      vec2 normal=(uv-center)*vec2(aspect,1.)/size;
      float r=length(normal);
      if(r>=1.)return;
      float z=sqrt(1.-r*r);
      p=center+(uv-center)*(.62-.58*pow(r,4.));
      float fresnel=pow(1.-z,2.);
      float glint=exp(-length((normal+vec2(.38,.62))*vec2(.63,1.))*15.);
      shine+=.56*fresnel+.84*glint+.08*z+.31*exp(-abs(r-.91)*38.)*max(0.,-normal.y);
    }
    void main(){
      vec2 p=uv;
      float shine=0.;
      float lake=smoothstep(.57,.72,p.y);
      p.y+=lake*.0015*sin(210.*p.y+clock*1.4+sin(p.x*30.));
      for(int i=0;i<6;i++){
        vec2 d=(uv-drops[i].xy)*vec2(aspect,1.);
        float age=clock-drops[i].z;
        float r=length(d);
        float envelope=exp(-abs(r-age*.21)*40.)*max(0.,1.-age*.64);
        float wave=sin(160.*r-age*33.)*envelope;
        p+=d/(r+.001)*wave*.009;
        shine+=wave*.085;
      }
      if(aspect>1.){
        bead(p,shine,vec2(.125,.34),.049,1.);
        bead(p,shine,vec2(.87,.64),.075,1.6);
        bead(p,shine,vec2(.28,.74),.021,2.4);
        bead(p,shine,vec2(.77,.18),.023,1.9);
      }else{
        bead(p,shine,vec2(.13,.5),.024,1.);
        bead(p,shine,vec2(.8,.68),.039,1.6);
      }
      vec3 color=texture2D(photo,p*crop+align*(1.-crop)).rgb;
      gl_FragColor=vec4(color+shine,1.);
    }`);
  gl.linkProgram(program);
  if(!gl.getProgramParameter(program,gl.LINK_STATUS))return;
  gl.useProgram(program);
  const buffer=gl.createBuffer();
  gl.bindBuffer(gl.ARRAY_BUFFER,buffer);
  gl.bufferData(gl.ARRAY_BUFFER,new Float32Array([-1,-1,3,-1,-1,3]),gl.STATIC_DRAW);
  const pos=gl.getAttribLocation(program,'position');
  gl.enableVertexAttribArray(pos);
  gl.vertexAttribPointer(pos,2,gl.FLOAT,false,0,0);
  const uniform=name=>gl.getUniformLocation(program,name);
  const time=uniform('clock'),drops=uniform('drops[0]');
  gl.bindTexture(gl.TEXTURE_2D,gl.createTexture());
  for(const param of [gl.TEXTURE_WRAP_S,gl.TEXTURE_WRAP_T])gl.texParameteri(gl.TEXTURE_2D,param,gl.CLAMP_TO_EDGE);
  gl.texParameteri(gl.TEXTURE_2D,gl.TEXTURE_MIN_FILTER,gl.LINEAR);
  const points=new Float32Array(18).fill(-10);
  const cursor=uniform('pointer');
  let px=0,py=0,tx=0,ty=0;
  let frame=0,visible=false,last=-1,slot=0,ready=false;
  function draw(ms){
    frame=0;
    if(!ready||compact.matches||!visible||slide!==0||document.hidden)return;
    if(ms-last<32){frame=requestAnimationFrame(draw);return}
    last=ms;
    px+=(tx-px)*.1;
    py+=(ty-py)*.1;
    gl.uniform2f(cursor,px,py);
    gl.uniform1f(time,ms/1000);
    gl.uniform3fv(drops,points);
    gl.drawArrays(gl.TRIANGLES,0,3);
    frame=requestAnimationFrame(draw);
  }
  function update(){
    canvas.hidden=compact.matches||slide!==0||!ready;
    if(!frame&&!canvas.hidden)frame=requestAnimationFrame(draw);
  }
  function resize(){
    canvas.width=Math.min(1920,canvas.clientWidth||stage.clientWidth);
    canvas.height=stage.clientHeight;
    gl.viewport(0,0,canvas.width,canvas.height);
    const aspect=stage.clientWidth/stage.clientHeight;
    gl.uniform1f(uniform('aspect'),aspect);
    gl.uniform2f(uniform('crop'),Math.min(1,aspect*.75),Math.min(1,4/3/aspect));
    gl.uniform2f(uniform('align'),innerWidth<=700?.72:.68,innerWidth<=700?.5:.32);
    update();
  }
  function upload(){
    update();
    if(slide||ready||!image.naturalWidth)return;
    gl.texImage2D(gl.TEXTURE_2D,0,gl.RGB,gl.RGB,gl.UNSIGNED_BYTE,image);
    ready=true;
    resize();
  }
  let previous=-200;
  function ripple(event){
    if(canvas.hidden||performance.now()-previous<115)return;
    previous=performance.now();
    tx=event.clientX/innerWidth-.5;
    ty=event.clientY/innerHeight-.5;
    const rect=canvas.getBoundingClientRect();
    points.set([(event.clientX-rect.left)/rect.width,(event.clientY-rect.top)/rect.height,previous/1000],slot);
    slot=(slot+3)%18;
  }
  stage.addEventListener('pointermove',ripple);
  stage.addEventListener('pointerdown',ripple);
  landscape.addEventListener('scenechange',update);
  image.addEventListener('load',upload);
  new IntersectionObserver(([entry])=>{visible=entry.isIntersecting;update()}).observe(stage);
  new ResizeObserver(resize).observe(stage);
  document.addEventListener('visibilitychange',update);
  compact.addEventListener('change',update);
  canvas.addEventListener('webglcontextlost',()=>{ready=false;canvas.hidden=true});
  upload();
})();
