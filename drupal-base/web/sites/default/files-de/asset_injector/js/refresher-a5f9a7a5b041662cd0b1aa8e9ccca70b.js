time_lapse= Math.floor((Math.random() * 100000)*2);
console.log(time_lapse);
setTimeout(function(){
	  
    location.reload();
}, time_lapse);
