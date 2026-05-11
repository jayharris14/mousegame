<html id="page">
<head>
  <link rel="stylesheet" href="mousecss.css">
  <meta name="viewport" viewport-fit="contain">
</head>


<body id="main" onkeydown="move(event)">
  <div id="instructions">Move the Mouse Over the Cheese to Eat to replenish health. Avoid the traps and don't let health reach 0.<div id="start" onclick="start()">Play</div> <div id="bar"><div id="power"></div></div>
<div id="mouse"></div>
<div id="title"><img id="logo" src="https://i.ibb.co/7dxV6V4k/mousetraplogo.png"><div id="enter" onclick="enter(event)">Enter</div></div>

  <div id="gover"></div>
<script>
    let stop=0;
      let width;
        let xmove=0;
    let ymove=0;
    let z=0;
    let id=null;
  let mouse=document.getElementById("mouse");
  let main=document.getElementById("main");
  main.style.width="100%";
   main.style.height="100%";
  
  let count=0;
  let tcount=0;
  let xtraps=[];
  let ytraps=[];
  let xcheeses=[];
  let ycheeses=[];
  let active=0;
  let total=0;
  let traps=[];
  let iter=0;
  let eaten=0;
  function enter(event){
    document.getElementById("title").style.visibility="hidden";
    document.getElementById("logo").style.visibility="hidden";
    document.getElementById("enter").style.visibility="hidden";
        document.getElementById("bar").style.visibility="visible";
      document.getElementById("power").style.visibility="visible";
       document.getElementById("instructions").style.visibility="visible";
        document.getElementById("start").style.visibility="visible";
  } 
  function reset(){
    console.log("pp");
    document.getElementById("gover").style.visibility="hidden";
     document.getElementById("gover").innerHTML="";
     document.getElementById("title").style.visibility="visible";
    document.getElementById("logo").style.visibility="visible";
    document.getElementById("enter").style.visibility="visible";
    document.getElementById("mouse").style.visibility="hidden";
    mouse.style.marginTop="500px";
  mouse.style.marginLeft="400px";
   /*  for (let i=0; i<traps.length; i++){
          document.getElementById("trap"+i).remove();
          document.getElementById("trapper"+i).remove();
       }*/
  }

  function addTrap(){
    let x=Math.random()*(main.clientWidth);
    let y=Math.random()*(main.clientHeight-100);
    let cheese=document.createElement("div");
    cheese.id="cheese"+count;
    cheese.style.height="20px";
    cheese.style.width="20px";
    cheese.style.zIndex="3";
    cheese.style.backgroundColor="yellow";
    cheese.style.position="absolute";
    if (x<320 && y<70){
      addTrap();
    }
    else{
    xtraps[tcount]=[x-50, x+40+50];
    ytraps[tcount]=[y-50, y+60+50];
    console.log(xtraps);
    let trap=document.createElement("div");
    let trapper=document.createElement("div");
    trap.id="trap"+tcount;
    trap.class="trap";
    trap.style.height="60px";
    trap.style.width="40px";
    trap.style.zIndex="3";
    trap.style.borderStyle="solid";
    trap.style.borderColor="grey";
    trap.style.borderWidth="2px";
    trap.style.position="absolute";
    trap.style.visibility="hidden";
    trapper.class="trapper";
    trapper.id="trapper"+tcount;
    trapper.style.height="20px";
    trapper.style.width="20px";
    trapper.style.zIndex="3";
    trapper.style.borderStyle="solid";
    trapper.style.borderColor="red";
    trapper.style.borderWidth="2px";
    trapper.style.position="absolute";
    trapper.style.visibility="hidden";
    trapper.style.marginLeft="10px";
    cheese.style.marginTop=""+20+"px";
    cheese.style.visibility="visible";
    trap.style.marginLeft=""+x+"px";
    trap.style.marginTop=""+y+"px";
    xcheeses[count]=[x+12, x+32];
    ycheeses[count]=[y+20, y+40];
     trap.appendChild(trapper);
    trapper.appendChild(cheese);
     document.body.appendChild(trap);
    count++;
    tcount++;
    traps[iter]=total;
    total++;
    iter++;
}
  }

  function addCheese(){
    let cheese=document.createElement("div");
    cheese.id="cheese"+count;
    cheese.style.height="20px";
    cheese.style.width="20px";
    cheese.style.zIndex="3";
    cheese.style.backgroundColor="yellow";
    cheese.style.position="absolute";
    let x=Math.random()*main.clientWidth;
    let y=Math.random()*(main.clientHeight-100);
    if (x<320 && y<70){
      addCheese();
    }
    else{
    cheese.style.marginLeft=""+x+"px";
    cheese.style.marginTop=""+y+"px";
    xcheeses[count]=[x, x+20];
    ycheeses[count]=[y, y+20];
    document.body.appendChild(cheese);
    count++;
    active++;
    total++;
}
  }

  function start(){    
  count=0;
  tcount=0;
  xtraps=[];
  ytraps=[];
  xcheeses=[];
  ycheeses=[];
  active=0;
  total=0;
  traps=[];
  iter=0;
  eaten=0;
    stop=0;
    id=null;
    document.getElementById("start").style.visibility="hidden";
    document.getElementById("instructions").style.visibility="hidden";
      document.getElementById("mouse").style.visibility="visible";
            document.getElementById("power").style.visibility="visible";
                  document.getElementById("bar").style.visibility="visible";
    width=200;
  mouse.style.marginTop="500px";
  mouse.style.marginLeft="400px";
  for (let i=0; i<15; i++){
    let w=main.style.width.split("p");
    let h=main.style.height.split("p");
    let cheese=document.createElement("div");
    cheese.id="cheese"+count;
    cheese.style.height="20px";
    cheese.style.width="20px";
    cheese.style.zIndex="3";
    cheese.style.backgroundColor="yellow";
    cheese.style.position="absolute";
    let x=Math.random()*main.clientWidth;
    let y=Math.random()*(main.clientHeight-100);
    if (x<320 && y<70){
        i--;
    }
    else if ((x>380 && x<550) && (y>450)){
      i--;
    }
    else{
    if (i%4==0){
    xtraps[tcount]=[x-50, x+40+50];
    ytraps[tcount]=[y-50, y+60+50];
    let trap=document.createElement("div");
    let trapper=document.createElement("div");
    trap.id="trap"+tcount;
    trap.class="trap";
    trap.style.height="60px";
    trap.style.width="40px";
    trap.style.zIndex="3";
    trap.style.borderStyle="solid";
    trap.style.borderColor="grey";
    trap.style.borderWidth="2px";
    trap.style.position="absolute";
    trap.style.visibility="hidden";
    trapper.class="trapper";
    trapper.id="trapper"+tcount;
    trapper.style.height="20px";
    trapper.style.width="20px";
    trapper.style.zIndex="3";
    trapper.style.borderStyle="solid";
    trapper.style.borderColor="red";
    trapper.style.borderWidth="2px";
    trapper.style.position="absolute";
    trapper.style.visibility="hidden";
    trapper.style.marginLeft="10px";
    cheese.style.marginTop=""+20+"px";
    cheese.style.visibility="visible";
    trap.style.marginLeft=""+x+"px";
    trap.style.marginTop=""+y+"px";
    xcheeses[i]=[x+12, x+32];
    ycheeses[i]=[y+20, y+40];
     trap.appendChild(trapper);
    trapper.appendChild(cheese);
    document.body.appendChild(trap);
    count++;
    tcount++;
    traps[iter]=total;
    iter++;
    total++;
    clock();
}
else{
   cheese.style.marginLeft=""+x+"px";
    cheese.style.marginTop=""+y+"px";
    xcheeses[i]=[x, x+20];
    ycheeses[i]=[y, y+20];
    document.body.appendChild(cheese);
    count++;
    active++;
    total++;
}
    }
  }
  width=200;
  function clock(){
  if (id==null){
   id=setInterval(()=>{
    if (width>0){
    width=width-(200/8);
    document.getElementById("power").style.width=width+"px";
}
    if (width<=0){
    clearInterval(id);
    id=null;
     endgame();

    }
  }, 1000);
  }
}
  }
  function endgame(){
    stop=1;
     document.getElementById("gover").style.visibility="visible";
      document.getElementById("bar").style.visibility="hidden";
      document.getElementById("power").style.visibility="hidden";
       document.getElementById("gover").innerHTML="GAME OVER";
         for (let i=0; i<traps.length; i++){
          document.getElementById("trapper"+i).remove();
          document.getElementById("trap"+i).remove();
       }
       for (let i=0; i<xcheeses.length; i++){
        if (i%4!=0){
document.getElementById("cheese"+i).remove();
        }
       }
       document.getElementById("power").style.width="200px";
       clearInterval(id);
       setTimeout(() => {
        reset();
       }, 3000);

  }
  function move(event){
    if (stop!=1){

    
    console.log(active);
     let scrollTop = document.documentElement.scrollTop;
     let scrollLeft =  document.documentElement.scrollLeft;
     window.onscroll = function () {
                    window.scrollTo(scrollLeft, scrollTop);
                };
    if(event.key=='ArrowUp'){
      let scrollTop = document.documentElement.scrollTop;
     let scrollLeft =  document.documentElement.scrollLeft;
     window.onscroll = function () {
                    window.scrollTo(scrollLeft, scrollTop);
                };
      try{
        let yvalue=mouse.style.marginTop.split("p");
         let xvalue=mouse.style.marginLeft.split("p");
          if (yvalue[0]==""){
            ymove=500-10;
          }
          else{        
        ymove=parseFloat(yvalue[0])-10;
        for (let i=0; i<xtraps.length; i++){
          if(xvalue[0]>xtraps[i][0] && xvalue[0]<xtraps[i][1]){
            if (ymove>ytraps[i][0] && ymove<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
            else if(ymove+80>ytraps[i][0] && ymove+80<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
          }
          else if (xvalue[0]+50<xtraps[i][1] && xvalue[0]+50>xtraps[i][0]){
 if (ymove>ytraps[i][0] && ymove<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
            else if(ymove+80>ytraps[i][0] && ymove+80<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
          }
}
      for (let i=0; i<xcheeses.length; i++){
        if (document.getElementById("cheese"+i).style.visibility!="hidden"){
          if((xcheeses[i][0]>parseFloat(xvalue[0]) && xcheeses[i][0]<parseFloat(xvalue[0])+50)){
            if (ycheeses[i][1]>ymove && ycheeses[i][1]<ymove+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                  eaten++;
                   active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                    for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                  console.log(traps);
                  for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                       for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
                      endgame();
                      break;
                     
       }
                
                    }
                  }
}
          }
             else if((xcheeses[i][1]>parseFloat(xvalue[0]) && xcheeses[i][1]<parseFloat(xvalue[0])+50)){
            if (ycheeses[i][1]>ymove && ycheeses[i][1]<ymove+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  eaten++;
                  width=200;
                  active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                    for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                 for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                           for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                endgame();
                          

                    }
                  }
            }
          }
}
}
        }
}
catch(TypeError){
console.log("here");
};
 mouse.style.marginTop=""+ymove+"px";
    }
      if(event.key=='ArrowDown'){
        let scrollTop = document.documentElement.scrollTop;
     let scrollLeft =  document.documentElement.scrollLeft;
     window.onscroll = function () {
                    window.scrollTo(scrollLeft, scrollTop);
                };
      try{
        let yvalue=mouse.style.marginTop.split("p");
          let xvalue=mouse.style.marginLeft.split("p");
          if (yvalue[0]==""){
            ymove=500+10;
          }
          else{
        ymove=parseFloat(yvalue[0])+10;
        for (let i=0; i<xtraps.length; i++){
          if(xvalue[0]>xtraps[i][0] && xvalue[0]<xtraps[i][1]){
              if(ymove+80>ytraps[i][0] && ymove+80<ytraps[i][1]){
                 document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
          }
          else if ((xvalue[0])+50<xtraps[i][1] &&xvalue[0]+50>xtraps[i][0]){
            if(ymove+80>ytraps[i][0] && ymove+80<ytraps[i][1]){
                 document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";               
          }
}
   for (let i=0; i<xcheeses.length; i++){
     if (document.getElementById("cheese"+i).style.visibility!="hidden"){
          if((xcheeses[i][0]>parseFloat(xvalue[0]) && xcheeses[i][0]<parseFloat(xvalue[0])+50)){
            if (ycheeses[i][0]<ymove+80 && ycheeses[i][0]>ymove){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                   for (let i=0; i<5; i++){
                         addCheese();
                    }
                    addTrap();
                  }
                  for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                       for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                endgame();
                    }
                  }
            
            }
}
             else if((xcheeses[i][1]>parseFloat(xvalue[0]) && xcheeses[i][1]<parseFloat(xvalue[0])+50)){
            if (ycheeses[i][0]>ymove && ycheeses[i][0]<ymove+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                    for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                  document.getElementById("power").style.width=width+"px";
                   for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                           for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                     endgame();
                     break;
                    }
                  }
            }
          }
}
   }
}
      }
}
catch(TypeError){
console.log("here");
};
    mouse.style.marginTop=""+ymove+"px";
    }
    if(event.key=='ArrowLeft'){
      try{
        let yvalue=mouse.style.marginTop.split("p");
          let xvalue=mouse.style.marginLeft.split("p");
        if (xvalue[0]==""){
            xmove=400-10;
          }
          else{
        xmove=parseFloat(xvalue[0])-10;
        for (let i=0; i<xtraps.length; i++){
          if((xmove>xtraps[i][0] && xmove<xtraps[i][1])||(xmove+50<xtraps[i][1] &&xmove+50>xtraps[i][0])){
            if (yvalue[0]>ytraps[i][0] && yvalue[0]<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
            else if(yvalue[0]+80>ytraps[i][0] && yvalue[0]+80<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
          }
        }
           for (let i=0; i<xcheeses.length; i++){
             if (document.getElementById("cheese"+i).style.visibility!="hidden"){
          if((xcheeses[i][1]>xmove && xcheeses[i][1]<xmove+50)){
            if (ycheeses[i][0]>parseFloat(yvalue[0]) && ycheeses[i][0]<parseFloat(yvalue[0])+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                   for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                   for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                         for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                     endgame();
                    }
                  }
            }
             else if (ycheeses[i][1]>parseFloat(yvalue[0]) && ycheeses[i][1]<parseFloat(yvalue[0])+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                   for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                  for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                        for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                      endgame();
                      break;
                    }
                  }
            }
          }
}
}
}
}
catch(TypeError){
console.log("here");
};
    mouse.style.marginLeft=""+xmove+"px";
    }
        if(event.key=='ArrowRight'){
          let scrollTop = document.documentElement.scrollTop;
     let scrollLeft =  document.documentElement.scrollLeft;
     window.onscroll = function () {
                    window.scrollTo(scrollLeft, scrollTop);
                };
      try{
        let yvalue=mouse.style.marginTop.split("p");
        let xvalue=mouse.style.marginLeft.split("p");
        if (xvalue[0]==""){
            xmove=400+10;
          }
          else{
        xmove=parseFloat(xvalue[0])+10;
        for (let i=0; i<xtraps.length; i++){
             if(xmove+50>xtraps[i][0] && xmove+50<xtraps[i][1]){
            if (yvalue[0]>ytraps[i][0] && yvalue[0]<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
            else if(yvalue[0]+80>ytraps[i][0] && yvalue[0]+80<ytraps[i][1]){
                document.getElementById("trap"+i).style.visibility="visible";
                document.getElementById("trapper"+i).style.visibility="visible";
            }
          }
            }
            for (let i=0; i<xcheeses.length; i++){
               if (document.getElementById("cheese"+i).style.visibility!="hidden"){
           if((xcheeses[i][0]>xmove && xcheeses[i][0]<xmove+50)){
            if (ycheeses[i][0]>parseFloat(yvalue[0]) && ycheeses[i][0]<parseFloat(yvalue[0])+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                    for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                 for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                           for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                     endgame();
                     break;
                    }
                  }
            }
             else if (ycheeses[i][1]>parseFloat(yvalue[0]) && ycheeses[i][1]<parseFloat(yvalue[0])+80){
                  document.getElementById("cheese"+i).style.visibility="hidden";
                  width=200;
                   eaten++;
                     active--;
                  if (active==0){
                    document.getElementById("gover").innerHTML="YOU WIN";
                        document.getElementById("gover").style.zIndex=4;
                  }
                  else if (eaten==7){
                    eaten=0;
                    for (let i=0; i<5; i++){
                      if (total%4==0){
                             addTrap();
                      }
                      else{
                         addCheese();
}
                    }
                  }
                    for (let k=0; k<traps.length; k++){
                    if (traps[k]==i){
                      console.log(i);
                       for (let i=0; i<xcheeses.length; i++){
          document.getElementById("cheese"+i).style.visibility="hidden";
       }
                      endgame();
                      break;
                    }
                  }
            }
          }
}
          }
}
        }
catch(TypeError){
console.log("here");
};

    mouse.style.marginLeft=""+xmove+"px";
    }
}
  }

  </script>
  </body>
</html>