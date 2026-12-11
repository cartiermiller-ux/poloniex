/* 热门行情：Vexus 只读适配器数据（纯 JS，无 jQuery 依赖） */
(function(){
	function fmtPrice(p){
		p = parseFloat(p);
		if(isNaN(p)) return '--';
		if(p >= 1000) return p.toFixed(2);
		if(p >= 1) return p.toFixed(4);
		if(p >= 0.01) return p.toFixed(6);
		return p.toFixed(8).replace(/0+$/,'').replace(/\.$/,'');
	}
	function render(data){
		var box = document.getElementById('topmarkets');
		if(!box) return;
		if(!data || data.code != 1 || !data.data || !data.data.length){ return; }
		var html = '';
		for(var i=0;i<data.data.length;i++){
			var x = data.data[i];
			var ch = parseFloat(x.change) || 0;
			var color = ch > 0 ? '#03A66D' : (ch < 0 ? '#e5484d' : '#8a94a6');
			var bg = ch > 0 ? 'rgba(3,166,109,.12)' : (ch < 0 ? 'rgba(229,72,77,.12)' : 'rgba(138,148,166,.12)');
			html += '<div style="display:flex;align-items:center;height:54px;padding:0 14px;border-bottom:1px solid #f4f6f8;">'
				+ '<div style="width:40%;font-size:14px;font-weight:600;color:#111;">' + x.symbol + '</div>'
				+ '<div style="width:32%;text-align:right;font-size:14px;font-weight:600;color:' + color + ';">' + fmtPrice(x.price) + '</div>'
				+ '<div style="width:28%;text-align:right;"><span style="display:inline-block;min-width:64px;text-align:center;padding:5px 6px;border-radius:5px;background:' + bg + ';color:' + color + ';font-size:12px;">' + (ch > 0 ? '+' : '') + ch.toFixed(2) + '%</span></div>'
				+ '</div>';
		}
		box.innerHTML = html;
	}
	function load(){
		var xhr = new XMLHttpRequest();
		xhr.open('GET', '/Trade/topmarkets?ts=' + Date.now(), true);
		xhr.onreadystatechange = function(){
			if(xhr.readyState === 4 && xhr.status === 200){
				try { render(JSON.parse(xhr.responseText)); } catch(e) {}
			}
		};
		xhr.send(null);
	}
	function start(){
		load();
		setInterval(load, 30000);
	}
	if(document.readyState === 'loading'){
		document.addEventListener('DOMContentLoaded', start);
	}else{
		start();
	}
})();
