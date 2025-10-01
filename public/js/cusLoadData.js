(function ( $ ) {
	$.fn.loadData = function(options) {
    var table 	= $(this);
    var data 	= [];
		var searchInputElementOriginal = {};
		var delay = (function(){
            var timer = 0;
            return function(callback, ms){
                clearTimeout (timer);
                timer = setTimeout(callback, ms);
            };
        })();
    var config 	= $.extend({
			url                   : '',
			primaryField          : '',
			sortBy                : '',
			orderBy               : 'DESC',
      pagingElement         : '',
      optionPagingElement   : '',
      searchFromDateElement : '',
      searchToDateElement   : '',
      searchFieldElement    : '',
      searchInputElement    : '',
      pageInfoElement       : '',
      rowNumber             : false,
      rowCheck              : false,
      columns               : [],
      mergeCells            : [],
      activePageNumber      : 1,
      itemsPerPage          : 10,
      itemsPerPageOption    : [10, 25, 50, 100],
      delayTime             : 1000,
      rowChecked            : [],
      queryParams           : {},
      rowDetail             : {},

      noRecordText          : 'Tidak ada data ditemukan...',
      loadingDataText       : 'Memuat data...',
      firstText             : '<i class="fa fa-angle-double-left"></i>',
      prevText              : '<i class="fa fa-angle-left"></i>',
      nextText              : '<i class="fa fa-angle-right"></i>',
      lastText              : '<i class="fa fa-angle-double-right"></i>',
      showingText           : 'Menampilkan',
      ofText                : 'dari',
      entriesText           : 'data',

      chart                 : false,
      chartElement          : '',
      chartbarColors        : ['#177bbb'],
      chartxLabelMargin     : 1,
      chartxLabelAngle      : 45,
      chartxkey             : '',
      chartykey             : [],
      chartlabels           : [],
      chartReverse          : false,

      ajaxFinish            : (function(){}),
    }, options);

		function BuildTableSection() {
			var tableString = "<thead></thead><tbody></tbody>";
			$(table).append(tableString);
		}

		// Regular cells
		function PrintNormalCells() {
			// Create a wrapper element for the regular cells
			var theadTitleString = "<tr id='thead-title'></tr>";
			$(table).find('thead').append(theadTitleString);

			// Show column number if it is enabled and mergecells array not defined
			if (config.rowNumber == true && config.mergeCells.length == 0) {
				var rowNumberString = "<th sortable='false' style='text-align: center; width: 20px;'>No</th>";
				$(table).find('#thead-title').append(rowNumberString);
			}

			// Show column checkbox if it is enabled and mergecells array not defined
			if (config.rowCheck == true && config.mergeCells.length == 0) {
				var rowCheckString = "<th sortable='false' style='text-align: center; width: 20px;'><input type='checkbox'></th>";
				$(table).find('#thead-title').append(rowCheckString);
				CheckAllRow();
			}

			if (!$.isEmptyObject(config.rowDetail) && config.mergeCells.length == 0) {
				var rowDetail = "<th sortable='false' style='text-align: center; width: 20px;'></th>";
				$(table).find('#thead-title').append(rowDetail);
			}

			// Show each column
			config.columns.forEach(function(row, i) {

				// Check if the position of these cells exist between the merged cells
				// If yes then show the cells but otherwise it does not need to display anything
				var print_normal_thead = false;
				if (config.mergeCells.length > 0) {
					config.mergeCells.forEach(function(row_cell) {
						if (i >= row_cell.index && i < row_cell.index + row_cell.colspan) {
							print_normal_thead = true;
						}
					});
				} else {
					print_normal_thead = true;
				}

				// Show the elements according to the conditions above
				var columnString;
				if (print_normal_thead) {
					columnString = "<th title='" + row.field + "' sortable='" + row.sortable + "' style='text-align: " + row.align + "; width: " + row.width + "px;'>" + row.title + "</th>";
				}

				$(table).find('#thead-title').append(columnString);
			});
		}

		// Post data
		function AjaxRequest(activePageNumber, itemsPerPage, dataSearch, complete) {
			var postData = $.extend({
				page				: activePageNumber,
				offset			: itemsPerPage,
				sort				: config.sortBy,
				order				: config.orderBy,
				dataSearch	: dataSearch
			}, config.queryParams);

			// Post data
			$.ajax({
				url 		: config.url,
				type 		: 'post',
				dataType 	: 'json',
				data 		: postData,
				success: function(responseJsonData) {
					data = responseJsonData;
					complete();
				}
			});
		}

		function CheckAllRow() {
			var selector = $(table).children('thead').find('input[type="checkbox"]');
			$(selector).on('click', function() {

				var arr = GetAllCheckbox();

				if ($(this).prop('checked')) {
					for (var z = 0; z < arr.length; z++) {
						$(arr[z]).prop('checked', true);

						var temp, found = false;
						for (var i = 0; i < config.rowChecked.length; i++) {
							if (config.rowChecked[i] == $(arr[z]).attr('value')) {
								found = true;
								temp = i;
							}
						}

						if (!found) {
							config.rowChecked[config.rowChecked.length] = parseInt($(arr[z]).attr('value'));
						}
					}
				} else {
					for (var z = 0; z < arr.length; z++) {
						$(arr[z]).prop('checked', false);

						var temp, found = false;
						for (var i = 0; i < config.rowChecked.length; i++) {
							if (config.rowChecked[i] == $(arr[z]).attr('value')) {
								found = true;
								temp = i;
							}
						}

						if (found) {
							config.rowChecked.splice(temp, 1);
						}
					}
				}
			});
		}

		function GetAllCheckbox() {
			var arr = [];
			$(table).find('.checkbox-column').each(function() {
				$(this).children().each(function(index, object) {
					arr[arr.length] = $(this);
				});
			});

			return arr;
		}

		// Sort data
		function SortData() {
			// Set sort data by primary field
			config.sortBy = config.primaryField;
			SortArrow();

			$(table).children('thead').children().children().each(function(index, object) {
				if ($(object).attr('sortable') != 'false') {
					$(this).css('cursor', 'pointer');
					$(this).on('click', function() {
						$(table).children('thead').children().children().each(function(index, object) {
							//$(this).children('span').remove();
							$(this).children('div.span_wrapper').remove();
						});

						SortArrow();
						var div = $('<div class="span_wrapper"></div>');
						$(div).css({
							'position' : 'relative',
							'display'	: 'inline'
						});
						var arrow = $('<span></span>');
						$(div).append(arrow);
						$(this).append(div);

						if ($(this).attr('data-sortby') == null || $(this).attr('data-sortby') == 'DESC') {
							$(this).attr('data-sortby', 'ASC');
							$(this).children().children('span').css({
								'width' 		: '0px',
								'height' 		: '0px',
								'border'	 	: '4px solid transparent',
								'border-bottom'	: '5px solid #333',
								'position'		: 'absolute',
								'margin-left'	: '5px',
								'margin-top'	: '3px'
							});
						} else {
							$(this).attr('data-sortby', 'DESC');
							$(this).children().children('span').css({
								'width' 		: '0px',
								'height' 		: '0px',
								'border'	 	: '4px solid transparent',
								'border-top' 	: '5px solid #333',
								'position'		: 'absolute',
								'margin-left'	: '5px',
								'margin-top'	: '7px'
							});
						}

						config.sortBy 	= this.title;
						config.orderBy 	= $(this).attr('data-sortby');

						// DisplayData(config.activePageNumber, config.itemsPerPage, SearchInput());
					});
				}
			});
		}

		function SortArrow() {
			$(table).children('thead').children().children().each(function(index, object) {
				if ($(object).attr('sortable') != 'false') {
					var div = $('<div class="span_wrapper"></div>');
					$(div).css({
						'position' : 'relative',
						'display'	: 'inline'
					});
					var arrow_up 	= $('<span></span>');
					$(arrow_up).css({
						'width' 		: '0px',
						'height' 		: '0px',
						'border'	 	: '4px solid transparent',
						'border-bottom'	: '5px solid #ccc',
						'position'		: 'absolute',
						'margin-left'	: '5px',
						'margin-top'	: '0px'
					});
					$(div).append(arrow_up);

					var arrow_down 	= $('<span></span>');
					$(arrow_down).css({
						'width' 		: '0px',
						'height' 		: '0px',
						'border'	 	: '4px solid transparent',
						'border-top' 	: '5px solid #ccc',
						'position'		: 'absolute',
						'margin-left'	: '5px',
						'margin-top'	: '11px'
					});
					$(div).append(arrow_down);
					$(this).append(div);
				}
			});
		}

		function datagridMessage(message) {
			var rowCount = config.columns.length + (GetUsedRow() + 1);
			var loading_temp = "<tr><td colspan='" + rowCount + "' style='text-align: center;'>" + message + "</td></tr>";
			$(table).find('tbody').html(loading_temp);
		}

		// Display data
		function DisplayData(activePageNumber, itemsPerPage, dataSearch) {
      // Loading status
      datagridMessage(config.loadingDataText);

      // Ajax post
      data = AjaxRequest(activePageNumber, itemsPerPage, dataSearch, function() {
        var pageNumber 	= (parseInt(activePageNumber) * itemsPerPage - itemsPerPage) + 1;
        var temp 		= "";
        var rowData 	= "";
        var rowIndex 	= "";
        if (data.total >= 1) {
          for (var i = 0; i < data.data.length; i++) {
            temp += "<tr class='main-row'>";

            // Show column number if it is enabled
            if (config.rowNumber) {
              temp += "<td style='text-align: center;'>" + pageNumber + "</td>";
            }

            // Show column checkbox if it is enabled
            if (config.rowCheck) {
              temp += "<td class='checkbox-column' style='text-align: center;'><input value='" + data.rows[i][config.primaryField] + "' type='checkbox'></td>";
            }

            if (!$.isEmptyObject(config.rowDetail)) {
              temp += "<td style='text-align: center;'>" +
              "<div class='detail-link' data-id='" + i + "' data-expand='false' style='width: 10px; height: 4px; margin-left: auto; margin-right: auto; cursor: pointer; margin-top: 8px; background-color: #595959; border: 1px solid #595959; -border-radius: 0.1em; -moz-border-radius: 0.1em; -webkit-border-radius: 0.1em;'>" +
              "<div style='width: 4px; height: 10px; cursor: pointer; margin-top: -4px; margin-left: 2px; background-color: #595959; border: 1px solid #595959; -border-radius: 0.1em; -moz-border-radius: 0.1em; -webkit-border-radius: 0.1em;'></div>" +
              "</div>" +
              "</td>";
            }

						// check if the column is worth undefined then call the anonymous function
						config.columns.forEach(function(rowColumn) {
							if (typeof data.data[i][rowColumn.field] !== 'undefined') {
								temp += "<td style='text-align: " + rowColumn.align + "; width: " + rowColumn.width + "px;' class='"+rowColumn.class+"'>" + data.data[i][rowColumn.field] + "</td>";
							} else if (typeof rowColumn.rowStyler !== 'undefined') {
								rowData = data.data[i];
								rowIndex = i;
								temp += "<td style='text-align: " + rowColumn.align + "; width: " + rowColumn.width + "px;' class='"+rowColumn.class+"'>" + rowColumn.rowStyler(data.data[i], i) + "</td>";
							} else {
								temp += "<td style='text-align: " + rowColumn.align + "; width: " + rowColumn.width + "px;' class='"+rowColumn.class+"'>Undefined</td>";
							}
						});

						temp += "</tr>";

						pageNumber++;
					}

					$(table).find('tbody').html(temp);
				} else {
					// Loading status
					datagridMessage(config.noRecordText);
				}

				// Display Chart
				if (config.chart == true) {
					DisplayChart(data);
				}

				// Paging data
				PagingData(activePageNumber, itemsPerPage);

				// Check uncheck row
				CheckRow();

				// Page info
				PageInfo(activePageNumber, itemsPerPage);

				// Detail row
				ShowDetailRow();

				config.ajaxFinish();
			});
		}

		// Display paging
		function PagingData(activePageNumber, itemsPerPage) {
			var temp = '';
			var first_link_disabled = activePageNumber > 1 ? '' : 'class="disabled"';
			temp += '<li class="page-item" ' + first_link_disabled + ' title="first"><a href="javascript:void(0);" class="page-link">' + config.firstText + '</a></li>';
			temp += '<li class="page-item" ' + first_link_disabled + ' title="prev"><a href="javascript:void(0);" class="page-link">' + config.prevText + '</a></li>';

			if (activePageNumber == Math.ceil(data.total / itemsPerPage) && activePageNumber - 2 >= 1) {
				temp += '<li class="page-item" title="' + (activePageNumber - 2) + '"><a href="javascript:void(0);" class="page-link">' + (activePageNumber - 2) + '</a></li>';
			}

			if (activePageNumber - 1 >= 1) {
				temp += '<li class="page-item" title="' + (activePageNumber - 1) + '"><a href="javascript:void(0);" class="page-link">' + (activePageNumber - 1) + '</a></li>';
			}

			temp += '<li class="active page-item" title="' + activePageNumber + '"><a href="javascript:void(0);" class="page-link">' + activePageNumber + '</a></li>';

			if (activePageNumber + 1 <= Math.ceil(data.total / itemsPerPage)) {
				temp += '<li class="page-item" title="' + (activePageNumber + 1) + '"><a href="javascript:void(0);" class="page-link">' + (activePageNumber + 1) + '</a></li>';
			}

			if (activePageNumber == 1 && Math.ceil(data.total / itemsPerPage) > 2) {
				temp += '<li class="page-item" title="' + (activePageNumber + 2) + '"><a href="javascript:void(0);" class="page-link">' + (activePageNumber + 2) + '</a></li>';
			}

			var last_link_disabled = activePageNumber < Math.ceil(data.total / itemsPerPage) ? '' : 'class="disabled"';
			temp += '<li class="page-item" ' + last_link_disabled + ' title="next"><a href="javascript:void(0);" class="page-link">' + config.nextText + '</a></li>';
			temp += '<li class="page-item" ' + last_link_disabled + ' title="last"><a href="javascript:void(0);" class="page-link">' + config.lastText + '</a></li>';

			$(config.pagingElement).html(temp);

			if (Math.ceil(data.total / itemsPerPage) > 1) {
				$(config.pagingElement).children('li').each(function() {
					$(this).on('click', function() {
						var isDisabled = $(this).hasClass('disabled');
						if (isDisabled != true) {
							if (this.title == "prev" && activePageNumber - 1 >= 1) {
								DisplayData(activePageNumber - 1, itemsPerPage, SearchInput());
								config.activePageNumber--;
							} else if (this.title == "next" && activePageNumber + 1 <= Math.ceil(data.total / itemsPerPage)) {
								DisplayData(activePageNumber + 1, itemsPerPage, SearchInput());
								config.activePageNumber++;
							} else if (this.title == "first") {
								DisplayData(1, itemsPerPage, SearchInput());
								config.activePageNumber = 1;
							} else if (this.title == "last") {
								var last_page_numer = Math.ceil(data.total / itemsPerPage);
								DisplayData(last_page_numer, itemsPerPage, SearchInput());
								config.activePageNumber = last_page_numer;
							} else if (parseInt(this.title) <= activePageNumber + 2 || parseInt(this.title) >= activePageNumber - 2) {
								DisplayData(parseInt(this.title), itemsPerPage, SearchInput());
								config.activePageNumber = this.title;
							}
						}
					});
				});
			} else {
				$(config.pagingElement).children('li').each(function() {
					$(this).off();
				});
			}
		}

		// Option paging
		function OptionPaging() {
			// Option item perpage
			var tempOption = "";
			for (var i = 0; i < config.itemsPerPageOption.length; i++) {
				tempOption += "<option value='" + config.itemsPerPageOption[i] + "'>" + config.itemsPerPageOption[i] + "</option>";
			}
			$(config.optionPagingElement).html(tempOption);
			$(config.optionPagingElement).val(config.itemsPerPage);
		}

		// Chek uncheck row
		function CheckRow() {
			$(table).find('.checkbox-column').each(function() {
				$(this).children().each(function(index, object) {

					// Check Checkbox sesuai array
					for (var i = 0; i < config.rowChecked.length; i++) {
						if (config.rowChecked[i] == $(this).attr('value')) {
							$(this).prop("checked", true);
						}
					}

					$(this).on('click', function() {
						var temp, found = false;
						for (var i = 0; i < config.rowChecked.length; i++) {
							if (config.rowChecked[i] == this.value) {
								found = true;
								temp = i;
							}
						}

						if (!found) {
							config.rowChecked[config.rowChecked.length] = parseInt(this.value);
						} else {
							config.rowChecked.splice(temp, 1);
						}

						CheckTheadCheckbox();
					});
				});
			});

			CheckTheadCheckbox();
		}

		function CheckTheadCheckbox() {
			// Uncheck thead checkbox
			var selector 	= $(table).children('thead').find('input[type="checkbox"]');
			var arr 		= GetAllCheckbox();
			var boolCheck	= true;

			for (var z = 0; z < arr.length; z++) {
				if (!$(arr[z]).prop("checked")) {
					boolCheck = false;
				}
			}

			if (boolCheck) {
				selector.prop('checked', true);
			} else {
				selector.prop('checked', false);
			}
		}

		function ShowDetailRow() {
			$(table).find('.detail-link').each(function() {
				$(this).off();
				$(this).on('click', function() {
					var rowIndex = $(this).attr('data-id');
					if ($(this).attr('data-expand') == 'false') {
					var formatter = "<tr id='detail-row-" + rowIndex + "' style='display: none;'>" +
										"<td colspan='3'></td>" +
										"<td colspan='9' class='detail-content'>" +
											config.rowDetail.formatter(data.rows[rowIndex], rowIndex)
										"</td>" +
									"</tr>";
					$(formatter).insertAfter($(this).closest("tr")).fadeIn();
					config.rowDetail.onExpandRow(data.rows[rowIndex], rowIndex);

					var temp = "<div class='detail-link' data-id='" + rowIndex + "' data-expand='true' style='width: 10px; height: 4px; margin-left: auto; margin-right: auto; cursor: pointer; margin-top: 8px; background-color: #595959; border: 1px solid #595959; -border-radius: 0.1em; -moz-border-radius: 0.1em; -webkit-border-radius: 0.1em;'></div>";
					$(this).closest("td").html(temp);
					} else {
						$(this).closest("tr").next().fadeOut(function() {
							$(this).remove();
						});

						var temp = "<div class='detail-link' data-id='" + rowIndex + "' data-expand='false' style='width: 10px; height: 4px; margin-left: auto; margin-right: auto; cursor: pointer; margin-top: 8px; background-color: #595959; border: 1px solid #595959; -border-radius: 0.1em; -moz-border-radius: 0.1em; -webkit-border-radius: 0.1em;'>" +
									"<div style='width: 4px; height: 10px; cursor: pointer; margin-top: -4px; margin-left: 2px; background-color: #595959; border: 1px solid #595959; -border-radius: 0.1em; -moz-border-radius: 0.1em; -webkit-border-radius: 0.1em;'></div>" +
								"</div>";
					$(this).closest("td").html(temp);
					}

					ShowDetailRow();
				});
			});
		}

		// Page info
		function PageInfo(activePageNumber, itemsPerPage) {
			if (data.total >= 1) {
				var limit, offset;

				limit 		= ((activePageNumber * itemsPerPage) - itemsPerPage) + 1;
				if (activePageNumber == Math.ceil(data.total / itemsPerPage)) {
					offset = (activePageNumber * itemsPerPage) - ((activePageNumber * itemsPerPage) - data.total);
				} else {
					offset = (activePageNumber * itemsPerPage);
				}

				$(config.pageInfoElement).html(config.showingText + ' ' + limit + ' - ' + offset + ' ' + config.ofText + ' ' + data.total + ' ' + config.entriesText);
			} else {
				$(config.pageInfoElement).html(config.showingText + ' ' + 0 + ' - ' + 0 + ' ' + config.ofText + ' ' + 0 + ' ' + config.entriesText);
			}
		}

		// Search data
		function Search() {
			// Save original search input element
			searchInputElementOriginal = {
				selector : config.searchInputElement,
				element : $(config.searchInputElement).clone()
			};

			config.columns.forEach(function(rowColumn, key) {
				if (rowColumn.search) {
					// Check for custom search
					if (rowColumn.custom_search == undefined) {
						$(config.searchFieldElement).append('<option value="' + rowColumn.field + '">' + rowColumn.title + '</option>');
					} else {
						$(config.searchFieldElement).append('<option data-option="' + key + '" value="' + rowColumn.field+ '">' + rowColumn.title + '</option>');
					}
				}
			});

			$(config.searchFromDateElement).on('changeDate', function() {
				delay(function(){
					DisplayData(1, config.itemsPerPage, SearchInput());
				}, config.delayTime );
			});

			$(config.searchFromDateElement).change(function() {
				delay(function(){
					DisplayData(1, config.itemsPerPage, SearchInput());
				}, config.delayTime );
			});

			$(config.searchToDateElement).on('changeDate', function() {
				delay(function(){
					DisplayData(1, config.itemsPerPage, SearchInput());
				}, config.delayTime );
			});

			$(config.searchToDateElement).change(function() {
				delay(function(){
					DisplayData(1, config.itemsPerPage, SearchInput());
				}, config.delayTime );
			});

			$(config.searchInputElement).on('keyup', function() {
				delay(function(){
					DisplayData(1, config.itemsPerPage, SearchInput());
				}, config.delayTime );
			});

			$(config.searchFieldElement).on('change', function() {
				CustomSearch($(this));
			});
		}

		// Generate Custom search
		function CustomSearch(el) {
			var costum_search = $(el).find('option:selected').attr('data-option');
			if (costum_search == undefined) {
				$(config.searchInputElement).replaceWith(searchInputElementOriginal.element);
				$(config.searchInputElement).on('keyup', function() {
					delay(function(){
						DisplayData(1, config.itemsPerPage, SearchInput());
					}, config.delayTime );
				});
			} else {
				var select = $('<select></select>');
				var column = $(el).find('option:selected').attr('value');
				config.columns.forEach(function(rowColumn, key) {
					if (rowColumn.field == column) {
						if (searchInputElementOriginal.selector.indexOf('.') == -1) {
							var selector = searchInputElementOriginal.selector.replace('#', '');
							$(select).attr('id', selector);
							$(select).attr('class', rowColumn.custom_search.appendClass);
						} else {
							var selector = searchInputElementOriginal.selector.replace('.', '');
							$(select).attr('class', rowColumn.custom_search.appendClass + ' ' + selector);
						}

						rowColumn.custom_search.option.forEach(function(rowColumn_, key_) {
							$(select).append('<option value="' + rowColumn_.value + '">' + rowColumn_.text + '</option>');
						});
					}
				});
				$(select).on('change', function() {
					delay(function(){
						DisplayData(1, config.itemsPerPage, SearchInput());
					}, config.delayTime );
				});
				$(config.searchInputElement).replaceWith(select);
			}

			delay(function(){
				DisplayData(1, config.itemsPerPage, SearchInput());
			}, config.delayTime );
		}

		this.getRowData = function(rowIndex) {
			return rowIndex == 'all' ? data.data : data.data[rowIndex];
		}

		// ================  BATAS DIPAKEK =========================


		// Merged cells
		function PrintMergeCells() {
			// Create a wrapper element for the merged cells
			var theadMergeCellsString = "<tr id='thead-merge-cells'></tr>";
			$(table).find('thead').append(theadMergeCellsString);

			// Show column number if it is enabled
			if (config.rowNumber == true) {
				var rowNumberString = "<th sortable='false' style='text-align: center; width: 20px;' rowspan='2'>No</th>";
				$(table).find('#thead-merge-cells').append(rowNumberString);
			}

			// Show column checkbox if it is enabled
			if (config.rowCheck == true) {
				var rowCheckString = "<th sortable='false' style='text-align: center; width: 20px;' rowspan='2'><input type='checkbox'></th>";
				$(table).find('#thead-merge-cells').append(rowCheckString);
				CheckAllRow();
			}

			if (!$.isEmptyObject(config.rowDetail)) {
				var rowDetail = "<th sortable='false' style='text-align: center; width: 20px;' rowspan='2'></th>";
				$(table).find('#thead-merge-cells').append(rowDetail);
			}

			// Check each merged cells by comparing an columns array and mergecells array
			config.columns.forEach(function(row_column, i) {

				var print_merge_thead = false;
				var align 		= '';
				var colspan 	= '';
				var title 		= '';

				// Check for each merged cells
				// If it is merged cells save property columns and show
				config.mergeCells.forEach(function(row_cell) {
					if (i == row_cell.index) {
						print_merge_thead = true;
						align 		= row_cell.align;
						colspan 	= row_cell.colspan;
						title 		= row_cell.title;
					}
				});

				// Check if the position of these cells exist between the merged cells
				// If yes then do not need to display anything
				if (!print_merge_thead) {
					config.mergeCells.forEach(function(row_cell) {
						if (i > row_cell.index && i < row_cell.index + row_cell.colspan) {
							print_merge_thead = null;
						}
					});
				}

				// Show the elements according to the conditions above
				var columnString = '';
				if (print_merge_thead) {
					columnString = "<th sortable='false' style='text-align: " + align + ";' colspan='" + colspan + "'>" + title + "</th>";
				} else if (print_merge_thead == false) {
					columnString = "<th title='" + row_column.field + "' sortable='" + row_column.sortable + "' style='text-align: " + row_column.align + "; width: " + row_column.width + "px;' rowspan='2'>" + row_column.title + "</th>";
				}

				$(table).find('#thead-merge-cells').append(columnString);
			});
		}
		//  == batas sudah PrintMergeCells  ==
		//  == End Cek PrintMergeCells  ==


		//  == batas sudah PrintNormalCells  ==
		//  == End Cek PrintNormalCells  ==


			//  == batas sudah AjaxRequest  ==
		//  == End Cek AjaxRequest  ==




		//  == batas sudah DisplayData  ==
		//  == End Cek DisplayData  ==

		// Display Chart
		function DisplayChart(data) {
			var ChartData = [];
			var setData	  = [];
			var data_row  = data.rows;

			if (data.rows.length > 0) {
				$.each(data.rows, function(value) {
					var temparr = {};
					eval('temparr.' + config.chartxkey + ' = this.' + config.chartxkey);
					$.each(config.chartykey, function(index, val) {
						var chartykey = this;
						eval('temparr.' + chartykey + ' = ' + eval('data_row[value].' + chartykey) );
					});
					ChartData.push(temparr);
				});

				if (config.chartReverse == true) {
					$.each(ChartData, function(index, val) {
						setData.push(ChartData[(ChartData.length - 1) - index]);
					});
				} else {
					setData = ChartData;
				}
			} else {
				var temparr = {};
				eval('temparr.' + config.chartxkey + ' = "' + config.noRecordText + '"');
				$.each(config.chartykey, function(index, val) {
					var chartykey = this;
					eval('temparr.' + chartykey + ' = 0');
				});
				setData.push(temparr);
			}
			chart.setData(setData);
		}
		//  == batas sudah DisplayChart ==
		//  == End Cek DisplayChart ==


		//  == batas sudah PagingData ==
		//  == End Cek PagingData ==


		//  == batas sudah CheckRow ==
		//  == End Cek CheckRow ==

		//  == batas sudah CheckTheadCheckbox ==
		//  == End Cek CheckTheadCheckbox ==

		//  == batas sudah GetAllCheckbox ==
		//  == End Cek GetAllCheckbox ==

		//  == batas sudah CheckAllRow ==
		//  == End Cek CheckAllRow ==


		//  == batas sudah PageInfo ==
		//  == End Cek PageInfo ==


		//  == batas sudah SortArrow ==
		//  == End Cek SortArrow ==


		//  == batas sudah SortData ==
		//  == End Cek SortData ==


		//  == batas sudah ShowDetailRow ==
		//  == End Cek ShowDetailRow ==


		//  == batas sudah Search ==
		//  == End Cek Search ==

    // Search data
    function SearchInput() {
      var from_date = $(config.searchFromDateElement).val();
      var to_date 	= $(config.searchToDateElement).val();
      var field 		= $(config.searchFieldElement).val();
      var value 		= $(config.searchInputElement).val();
      var temp      = { field : field, value : value };

      if (value == '' && from_date == '' && to_date == '') {
        temp = '';
      } else {
        temp =  { field : field, value : value, from_date : from_date, to_date : to_date};
      }

      return temp;
    }



		// Check used row
		function GetUsedRow() {
			var temp = -1;
			config.rowNumber == true ? temp += 1 : '';
			config.rowCheck == true ? temp += 1 : '';
			!$.isEmptyObject(config.rowDetail) ? temp += 1 : '';
			return temp;
		}

// ================ Start RUN ===============================
    this.run = function() {
			// Create the table parts
			BuildTableSection();

			// View regular column header table
			PrintNormalCells();

			// Sort data
			SortData();

			// Display data
			DisplayData(config.activePageNumber, config.itemsPerPage, SearchInput());

			// Option paging
			OptionPaging();

			// Search
			Search();
			// ================== Batas Dipakai ================

			// View merged cells if the mergecells array is defined
			// if (config.mergeCells.length > 0) {
			// 	PrintMergeCells();
			// }









    }

    return this;
  };
}( jQuery ));
// function loadData(dtLoad, page) {
//   var tableString = "<thead class='headData'></thead><tbody class='resultData'></tbody>";
//   var head = '';
//   var vwPg = '';
//   head += '<tr>';
//   head += '<td width="10px">&nbsp</td>';
//   head += '<td width="10px">No</td>';
//   $.each(dtLoad.column, function(k,h){
//     head += '<td width="'+h.width+'">'+h.title+'</td>';
//   });
//   head += '</tr>';
//
//   $('#loadData').append(tableString);
//   $('.headData').append(head);
//
//   // create select view data
//   vwPg += '<option value="10" selected>10</option>';
//   vwPg += '<option value="25">25</option>';
//   vwPg += '<option value="50">50</option>';
//   vwPg += '<option value="100">100</option>';
//   $('#lngDt').append(vwPg);
//
//   reloadData(1);
// }
// $('#lngDt').change(function(){ reloadData(1); });
//
// function reloadData(page) {
//   var jmlKolom = dtLoad.column.length + 2;
//   $('.resultData').html('<tr><td colspan="'+jmlKolom+'" align="center">Memuat data...</td></tr>');
//   var url = dtLoad.url+"?page="+page;
//   var search = $('#search-data').val();
//   var lngDt = $('#lngDt').val();
//   if (dtLoad.customFilter != false) {
//     var customFilter = [];
//     dtLoad.customFilter.forEach(function(rowFilter) {
//       var valFilter = document.getElementById(rowFilter.idName).value;
//       var customFilters = {'field' : rowFilter.field, 'values' : valFilter};
//       customFilter.push(customFilters);
//     });
//   }else{
//     var customFilter = dtLoad.customFilter;
//   };
//   $.post(url,{search:search, lngDt:lngDt, customFilter:customFilter}).done(function(data){
//     if (data.status == 'success') {
//       $('.resultData').empty();
//       $('#paging').empty();
//       var tag = '';
//       var info = '';
//       var no = ((parseInt(page)-1)* lngDt) + 1;
//       if (data.row.data.length != 0) {
//         for(var i = 0; i < data.row.data.length; i++){
//           tag += '<tr>';
//           tag += '<td align="center" class="pl-0 pr-1">';
//           // tag += '<input type="checkbox" name="'+dtLoad.primaryField+'" id="checkData" value="'+data.row.data[i][dtLoad.primaryField]+'">';
//           tag += '<label class="custom-control custom-checkbox m-0">';
//           tag += '<input type="checkbox" name="id_data[]" id="checkData" value="'+data.row.data[i][dtLoad.primaryField]+'" class="custom-control-input"><span class="custom-control-label" style="position:absolute;right:60%;">&nbsp</span>';
//           tag += '</label>';
//           tag += '</td>';
//           tag += '<td align="center">'+no+'</td>';
//           dtLoad.column.forEach(function(rowColumn) {
//             if (typeof data.row.data[i][rowColumn.field] !== 'undefined') {
//               tag += '<td align="'+rowColumn.align+'">'+data.row.data[i][rowColumn.field]+'</td>';
//             }else if (typeof rowColumn.rowStyler !== 'undefined') {
//               rowData = data.row.data[i];
//               rowIndex = i;
//               tag += '<td align="'+rowColumn.align+'">'+rowColumn.rowStyler(data.row.data[i], i)+'</td>';
//             }else{
//               tag += '<td align="'+rowColumn.align+'">Undefined</td>';
//             }
//           })
//           tag += '</tr>';
//           no++;
//         }
//       }else {
//         tag += '<tr><td colspan="'+jmlKolom+'" align="center">Tidak ada data ditemukan...</td></tr>';
//       }
//       $('.resultData').html(tag);
//
//       // Informasi
//       if (data.row.data.length != 0) {
//         info += 'Menampilkan '+ (((parseInt(page)-1)* lngDt)+1);
//       }else{
//         info += 'Menampilkan 0';
//       }
//       no = no - 1;
//       info += ' - '+no+' dari '+data.row.total+' data';
//       $('.info-data').html(info);
//
//       // pagination
//       loadPagination(data.row);
//     }else{
//       swal("MAAF !","Terjadi Kesalahan !!", "warning");
//     }
//   }).fail(function() {
//     reloadData(page);
//   });
// }
//
// function loadPagination(row) {
//   var hlm = '';
//   var pgFirst = row.first_page_url.split('?page=');
//   var pgLast = row.last_page_url.split('?page=');
//   hlm += '<li class="page-item">';
//   if (pgFirst[1] != row.current_page) {
//     hlm += '<a class="page-link" href="javascript:void(0)" onclick="reloadData('+pgFirst[1]+')" aria-label="Previous">';
//   }else{
//     hlm += '<a class="page-link cusDisabled cur-noDrop" href="javascript:void(0)" aria-label="Previous">';
//   }
//   hlm += '<span aria-hidden="true">&laquo;</span><span class="sr-only">Previous</span>';
//   hlm += '</a>';
//   hlm += '</li>';
//   if (row.prev_page_url != null) {
//     var pgPrev = row.prev_page_url.split('?page=');
//     if (row.current_page > 2) {
//       var prevPgPrev = parseInt(pgPrev[1])-1;
//       hlm += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="reloadData('+prevPgPrev+')">'+prevPgPrev+'</a></li>';
//     }
//     hlm += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="reloadData('+pgPrev[1]+')">'+pgPrev[1]+'</a></li>';
//   }
//   hlm += '<li class="page-item active"><a class="page-link" href="javascript:void(0)">'+row.current_page+'</a></li>';
//   if (row.next_page_url != null) {
//     var pgNext = row.next_page_url.split('?page=');
//     hlm += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="reloadData('+pgNext[1]+')">'+pgNext[1]+'</a></li>';
//     if (pgLast[1] > parseInt(row.current_page) + 1) {
//       var nextpgNext = parseInt(pgNext[1])+1;
//       hlm += '<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="reloadData('+nextpgNext+')">'+nextpgNext+'</a></li>';
//     }
//   }
//   hlm += '<li class="page-item">';
//   if (pgLast[1] != row.current_page) {
//     hlm += '<a class="page-link" href="javascript:void(0)" onclick="reloadData('+pgLast[1]+')" aria-label="Next">';
//   }else{
//     hlm += '<a class="page-link cusDisabled cur-noDrop" href="javascript:void(0)" aria-label="Next">';
//   }
//   hlm += '<span aria-hidden="true">&raquo;</span><span class="sr-only">Next</span>';
//   hlm += '</a>';
//   hlm += '</li>';
//   $('#paging').html(hlm);
// }
