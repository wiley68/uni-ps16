function create_uni_kop() {
	const url_uni = $("#link_to_getmappings_uni").val();
	const rows_id = document.getElementsByName('uni_category_id');
	const rows_kop = document.getElementsByName('uni_category_kop');
	const rows_promo = document.getElementsByName('uni_category_promo');
	const rows_kimb = document.getElementsByName('uni_category_kimb');
	const rows_kimb_time = document.getElementsByName('uni_category_kimb_time');
	const rows_kimb_3 = document.getElementsByName('uni_category_kimb_3');
	const rows_glp_3 = document.getElementsByName('uni_category_glp_3');
	const rows_kimb_4 = document.getElementsByName('uni_category_kimb_4');
	const rows_glp_4 = document.getElementsByName('uni_category_glp_4');
	const rows_kimb_5 = document.getElementsByName('uni_category_kimb_5');
	const rows_glp_5 = document.getElementsByName('uni_category_glp_5');
	const rows_kimb_6 = document.getElementsByName('uni_category_kimb_6');
	const rows_glp_6 = document.getElementsByName('uni_category_glp_6');
	const rows_kimb_9 = document.getElementsByName('uni_category_kimb_9');
	const rows_glp_9 = document.getElementsByName('uni_category_glp_9');
	const rows_kimb_10 = document.getElementsByName('uni_category_kimb_10');
	const rows_glp_10 = document.getElementsByName('uni_category_glp_10');
	const rows_kimb_12 = document.getElementsByName('uni_category_kimb_12');
	const rows_glp_12 = document.getElementsByName('uni_category_glp_12');
	const rows_kimb_15 = document.getElementsByName('uni_category_kimb_15');
	const rows_glp_15 = document.getElementsByName('uni_category_glp_15');
	const rows_kimb_18 = document.getElementsByName('uni_category_kimb_18');
	const rows_glp_18 = document.getElementsByName('uni_category_glp_18');
	const rows_kimb_24 = document.getElementsByName('uni_category_kimb_24');
	const rows_glp_24 = document.getElementsByName('uni_category_glp_24');
	const rows_kimb_30 = document.getElementsByName('uni_category_kimb_30');
	const rows_glp_30 = document.getElementsByName('uni_category_glp_30');
	const rows_kimb_36 = document.getElementsByName('uni_category_kimb_36');
	const rows_glp_36 = document.getElementsByName('uni_category_glp_36');
	const uni_categories = new Array(rows_id.length);
	for(let i=0; i<rows_id.length; i++){
		uni_categories[i] = {
			'category_id':parseInt(rows_id[i].innerHTML),
			'kop':rows_kop[i].value,
			'promo':rows_promo[i].value,
			'kimb':rows_kimb[i].value,
			'kimb_time':rows_kimb_time[i].value,
			'stats': {
				'kimb_3': rows_kimb_3[i].value,
				'glp_3': rows_glp_3[i].value,
				'kimb_4': rows_kimb_4[i].value,
				'glp_4': rows_glp_4[i].value,
				'kimb_5': rows_kimb_5[i].value,
				'glp_5': rows_glp_5[i].value,
				'kimb_6': rows_kimb_6[i].value,
				'glp_6': rows_glp_6[i].value,
				'kimb_9': rows_kimb_9[i].value,
				'glp_9': rows_glp_9[i].value,
				'kimb_10': rows_kimb_10[i].value,
				'glp_10': rows_glp_10[i].value,
				'kimb_12': rows_kimb_12[i].value,
				'glp_12': rows_glp_12[i].value,
				'kimb_15': rows_kimb_15[i].value,
				'glp_15': rows_glp_15[i].value,
				'kimb_18': rows_kimb_18[i].value,
				'glp_18': rows_glp_18[i].value,
				'kimb_24': rows_kimb_24[i].value,
				'glp_24': rows_glp_24[i].value,
				'kimb_30': rows_kimb_30[i].value,
				'glp_30': rows_glp_30[i].value,
				'kimb_36': rows_kimb_36[i].value,
				'glp_36': rows_glp_36[i].value
			}
		};
	}
	$.ajax({
		url : url_uni,
		type : 'POST',
		dataType: 'json',
		data : {
			uni_categories_kop : uni_categories
		},
		success : function( json ) {
			if (json.result == 'success'){
				alert("Успешно записахте промените в таблицата със съответствия на Категории и КОП на SmartUCF UNI Credit системата.");
			}
		}
	});
};

function refresh_uni_cache() {
	const cid = $("input[name='unipayment_unicid']").val();
	const url_refresh_uni = $("#link_to_refresh_cache_uni").val();
	$.ajax({
		url : url_refresh_uni,
		type : 'POST',
		dataType: 'json',
		data : {
			cid : cid
		},
		success : function( json ) {
			if (json.result == 'success'){
				alert("Кешът беше обновен.");
			}
		}
	});
}
