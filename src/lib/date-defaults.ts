export function todayDate(){return dateString(new Date());}
function dateString(d:Date){return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;}
export function lastMonthDate(){const d=new Date();const day=d.getDate();d.setDate(1);d.setMonth(d.getMonth()-1);const end=new Date(d.getFullYear(),d.getMonth()+1,0).getDate();d.setDate(Math.min(day,end));return dateString(d);}
