/******/ (function(modules) { // webpackBootstrap
/******/ 	// The module cache
/******/ 	var installedModules = {};
/******/
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/
/******/ 		// Check if module is in cache
/******/ 		if(installedModules[moduleId]) {
/******/ 			return installedModules[moduleId].exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = installedModules[moduleId] = {
/******/ 			i: moduleId,
/******/ 			l: false,
/******/ 			exports: {}
/******/ 		};
/******/
/******/ 		// Execute the module function
/******/ 		modules[moduleId].call(module.exports, module, module.exports, __webpack_require__);
/******/
/******/ 		// Flag the module as loaded
/******/ 		module.l = true;
/******/
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/
/******/
/******/ 	// expose the modules object (__webpack_modules__)
/******/ 	__webpack_require__.m = modules;
/******/
/******/ 	// expose the module cache
/******/ 	__webpack_require__.c = installedModules;
/******/
/******/ 	// define getter function for harmony exports
/******/ 	__webpack_require__.d = function(exports, name, getter) {
/******/ 		if(!__webpack_require__.o(exports, name)) {
/******/ 			Object.defineProperty(exports, name, { enumerable: true, get: getter });
/******/ 		}
/******/ 	};
/******/
/******/ 	// define __esModule on exports
/******/ 	__webpack_require__.r = function(exports) {
/******/ 		if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 			Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 		}
/******/ 		Object.defineProperty(exports, '__esModule', { value: true });
/******/ 	};
/******/
/******/ 	// create a fake namespace object
/******/ 	// mode & 1: value is a module id, require it
/******/ 	// mode & 2: merge all properties of value into the ns
/******/ 	// mode & 4: return value when already ns object
/******/ 	// mode & 8|1: behave like require
/******/ 	__webpack_require__.t = function(value, mode) {
/******/ 		if(mode & 1) value = __webpack_require__(value);
/******/ 		if(mode & 8) return value;
/******/ 		if((mode & 4) && typeof value === 'object' && value && value.__esModule) return value;
/******/ 		var ns = Object.create(null);
/******/ 		__webpack_require__.r(ns);
/******/ 		Object.defineProperty(ns, 'default', { enumerable: true, value: value });
/******/ 		if(mode & 2 && typeof value != 'string') for(var key in value) __webpack_require__.d(ns, key, function(key) { return value[key]; }.bind(null, key));
/******/ 		return ns;
/******/ 	};
/******/
/******/ 	// getDefaultExport function for compatibility with non-harmony modules
/******/ 	__webpack_require__.n = function(module) {
/******/ 		var getter = module && module.__esModule ?
/******/ 			function getDefault() { return module['default']; } :
/******/ 			function getModuleExports() { return module; };
/******/ 		__webpack_require__.d(getter, 'a', getter);
/******/ 		return getter;
/******/ 	};
/******/
/******/ 	// Object.prototype.hasOwnProperty.call
/******/ 	__webpack_require__.o = function(object, property) { return Object.prototype.hasOwnProperty.call(object, property); };
/******/
/******/ 	// __webpack_public_path__
/******/ 	__webpack_require__.p = "/";
/******/
/******/
/******/ 	// Load entry module and return exports
/******/ 	return __webpack_require__(__webpack_require__.s = 7);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./Modules/Media/Resources/assets/admin/js/ImagePicker.js":
/*!****************************************************************!*\
  !*** ./Modules/Media/Resources/assets/admin/js/ImagePicker.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "default", function() { return _default; });
/* harmony import */ var _MediaPicker__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./MediaPicker */ "./Modules/Media/Resources/assets/admin/js/MediaPicker.js");
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }



var _default = /*#__PURE__*/function () {
  function _default() {
    var _this = this;

    _classCallCheck(this, _default);

    $('.image-picker').on('click', function (e) {
      _this.pickImage(e);
    });
    this.sortable();
    this.removeImageEventListener();
  }

  _createClass(_default, [{
    key: "pickImage",
    value: function pickImage(e) {
      var _this2 = this;

      var inputName = e.currentTarget.dataset.inputName;
      var multiple = e.currentTarget.hasAttribute('data-multiple');
      var picker = new _MediaPicker__WEBPACK_IMPORTED_MODULE_0__["default"]({
        type: 'image',
        multiple: multiple
      });
      picker.on('select', function (file) {
        _this2.addImage(inputName, file, multiple, e.currentTarget);
      });
    }
  }, {
    key: "addImage",
    value: function addImage(inputName, file, multiple, target) {
      var html = this.getTemplate(inputName, file);

      if (multiple) {
        var multipleImagesWrapper = $(target).next('.multiple-images');
        multipleImagesWrapper.find('.image-holder.placeholder').remove();
        multipleImagesWrapper.find('.image-list').append(html);
      } else {
        $(target).siblings('.single-image').html(html);
      }
    }
  }, {
    key: "getTemplate",
    value: function getTemplate(inputName, file) {
      return $("\n            <div class=\"image-holder\">\n                <img src=\"".concat(file.path, "\">\n                <button type=\"button\" class=\"btn remove-image\"></button>\n                <input type=\"hidden\" name=\"").concat(inputName, "\" value=\"").concat(file.id, "\">\n            </div>\n        "));
    }
  }, {
    key: "sortable",
    value: function sortable() {
      var imageList = $('.image-list');

      if (imageList.length > 0) {
        Sortable.create(imageList[0], {
          animation: 150
        });
      }
    }
  }, {
    key: "removeImageEventListener",
    value: function removeImageEventListener() {
      var _this3 = this;

      $('.image-holder-wrapper').on('click', '.remove-image', function (e) {
        e.preventDefault();
        console.log(e.currentTarget.dataset);
        var imageHolderWrapper = $(e.currentTarget).closest('.image-holder-wrapper');

        if (imageHolderWrapper.find('.image-holder').length === 1) {
          imageHolderWrapper.html(_this3.getImagePlaceholder(e.currentTarget.dataset.inputName));
        }

        $(e.currentTarget).parent().remove();
      });
    }
  }, {
    key: "getImagePlaceholder",
    value: function getImagePlaceholder(inputName) {
      return "\n            <div class=\"image-holder placeholder cursor-auto\">\n                <i class=\"fa fa-picture-o\"></i>\n                <input type=\"hidden\" name=\"".concat(inputName, "\">\n            </div>\n        ");
    }
  }]);

  return _default;
}();



/***/ }),

/***/ "./Modules/Media/Resources/assets/admin/js/MediaPicker.js":
/*!****************************************************************!*\
  !*** ./Modules/Media/Resources/assets/admin/js/MediaPicker.js ***!
  \****************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "default", function() { return _default; });
/* harmony import */ var _sass_media_picker_scss__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../sass/media-picker.scss */ "./Modules/Media/Resources/assets/admin/sass/media-picker.scss");
/* harmony import */ var _sass_media_picker_scss__WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_sass_media_picker_scss__WEBPACK_IMPORTED_MODULE_0__);
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }



var _default = /*#__PURE__*/function () {
  function _default(options) {
    _classCallCheck(this, _default);

    this.options = _.merge({
      type: null,
      multiple: false,
      route: 'admin.file_manager.index',
      title: trans('media::media.file_manager.title'),
      message: trans('media::messages.image_has_been_added')
    }, options);
    this.events = {};
    this.frame = this.getFrame();
    this.appendModalToBody();
    this.openFrame();
  }

  _createClass(_default, [{
    key: "on",
    value: function on(event, handler) {
      this.events[event] = handler;
    }
  }, {
    key: "getFrame",
    value: function getFrame() {
      var src = route(this.options.route, {
        type: this.options.type,
        multiple: this.options.multiple
      });
      return $("<iframe class=\"file-manager-iframe\" frameborder=\"0\" src=\"".concat(src, "\"></iframe>"));
    }
  }, {
    key: "appendModalToBody",
    value: function appendModalToBody() {
      if ($('.media-picker-modal').length === 1) {
        return;
      }

      $('body').append(this.getModal());
    }
  }, {
    key: "openFrame",
    value: function openFrame() {
      var _this = this;

      this.showModal();
      this.frame.on('load', function () {
        _this.selectMedia();
      });
    }
  }, {
    key: "showModal",
    value: function showModal() {
      var modal = $('.media-picker-modal').modal('show');
      this.setFrameHeight();
      this.setModalTitle(modal);
      this.setModalBody(modal);
      this.closeModalOnEsc(modal);
    }
  }, {
    key: "setFrameHeight",
    value: function setFrameHeight() {
      this.frame.css('height', window.innerHeight * 0.8);
    }
  }, {
    key: "setModalTitle",
    value: function setModalTitle(modal) {
      modal.find('.modal-title').text(this.options.title);
    }
  }, {
    key: "setModalBody",
    value: function setModalBody(modal) {
      modal.find('.modal-body').html(this.frame);
    }
  }, {
    key: "closeModalOnEsc",
    value: function closeModalOnEsc(modal) {
      var _this2 = this;

      $(document).on('keydown', function (e) {
        if (e.keyCode === 27) {
          modal.modal('hide');
        }
      });
      this.frame.on('load keydown', function () {
        _this2.frame.contents().on('keydown', function (e) {
          if (e.keyCode === 27) {
            modal.modal('hide');
          }
        });
      });
    }
  }, {
    key: "selectMedia",
    value: function selectMedia() {
      var _this3 = this;

      this.frame.contents().find('.table').on('click', '.select-media', function (e) {
        e.preventDefault();

        _this3.events['select'](e.currentTarget.dataset);

        if (_this3.options.multiple) {
          if (_this3.options.message) {
            notify('success', _this3.options.message, {
              context: _this3.frame.contents()
            });
          }
        } else {
          $('.media-picker-modal').modal('hide');
        }
      });
    }
  }, {
    key: "getModal",
    value: function getModal() {
      return "\n            <div class=\"media-picker-modal modal fade\" role=\"dialog\">\n                <div class=\"modal-dialog clearfix\">\n                    <div class=\"modal-content col-md-10 col-sm-11 clearfix\">\n                        <div class=\"row\">\n                            <div class=\"modal-header\">\n                                <a type=\"button\" class=\"close\" data-dismiss=\"modal\">&times;</a>\n                                <h4 class=\"modal-title\"></h4>\n                            </div>\n\n                            <div class=\"modal-body\"></div>\n                        </div>\n                    </div>\n                </div>\n            </div>\n        ";
    }
  }]);

  return _default;
}();



/***/ }),

/***/ "./Modules/Media/Resources/assets/admin/js/Uploader.js":
/*!*************************************************************!*\
  !*** ./Modules/Media/Resources/assets/admin/js/Uploader.js ***!
  \*************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "default", function() { return _default; });
!(function webpackMissingModule() { var e = new Error("Cannot find module 'dropzone'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());
function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

function _defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } }

function _createClass(Constructor, protoProps, staticProps) { if (protoProps) _defineProperties(Constructor.prototype, protoProps); if (staticProps) _defineProperties(Constructor, staticProps); return Constructor; }



var _default = /*#__PURE__*/function () {
  function _default() {
    _classCallCheck(this, _default);

    !(function webpackMissingModule() { var e = new Error("Cannot find module 'dropzone'"); e.code = 'MODULE_NOT_FOUND'; throw e; }()).autoDiscover = false;
    this.dropzone = new !(function webpackMissingModule() { var e = new Error("Cannot find module 'dropzone'"); e.code = 'MODULE_NOT_FOUND'; throw e; }())('.dropzone', {
      url: route('admin.media.store'),
      autoProcessQueue: true,
      maxFilesize: FleetCart.maxFileSize
    });
    this.dropzone.on('sending', this.sending);
    this.dropzone.on('success', this.success);
    this.dropzone.on('error', this.error);
  }

  _createClass(_default, [{
    key: "sending",
    value: function sending(file, xhr) {
      xhr.timeout = 3600000;
      $('.alert-danger').remove();
    }
  }, {
    key: "success",
    value: function success() {
      if (this.getUploadingFiles().length === 0 && this.getQueuedFiles().length === 0) {
        setTimeout(DataTable.reload, 1000, '#media-table .table');
      }
    }
  }, {
    key: "error",
    value: function error(file, response) {
      $('.dz-progress').css('z-index', 1);
      $(file.previewElement).find('.dz-error-message').text(response.message);
    }
  }]);

  return _default;
}();



/***/ }),

/***/ "./Modules/Media/Resources/assets/admin/js/main.js":
/*!*********************************************************!*\
  !*** ./Modules/Media/Resources/assets/admin/js/main.js ***!
  \*********************************************************/
/*! no exports provided */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ImagePicker__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ImagePicker */ "./Modules/Media/Resources/assets/admin/js/ImagePicker.js");
/* harmony import */ var _MediaPicker__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./MediaPicker */ "./Modules/Media/Resources/assets/admin/js/MediaPicker.js");
/* harmony import */ var _Uploader__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Uploader */ "./Modules/Media/Resources/assets/admin/js/Uploader.js");



window.MediaPicker = _MediaPicker__WEBPACK_IMPORTED_MODULE_1__["default"];

if ($('.image-picker').length !== 0) {
  new _ImagePicker__WEBPACK_IMPORTED_MODULE_0__["default"]();
}

if ($('.dropzone').length !== 0) {
  new _Uploader__WEBPACK_IMPORTED_MODULE_2__["default"]();
}

/***/ }),

/***/ "./Modules/Media/Resources/assets/admin/sass/media-picker.scss":
/*!*********************************************************************!*\
  !*** ./Modules/Media/Resources/assets/admin/sass/media-picker.scss ***!
  \*********************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../../../node_modules/css-loader!../../../../../../node_modules/postcss-loader/src??ref--24-2!../../../../../../node_modules/sass-loader/dist/cjs.js??ref--24-3!./media-picker.scss */ "./node_modules/css-loader/index.js!./node_modules/postcss-loader/src/index.js?!./node_modules/sass-loader/dist/cjs.js?!./Modules/Media/Resources/assets/admin/sass/media-picker.scss");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/css-loader/index.js!./node_modules/postcss-loader/src/index.js?!./node_modules/sass-loader/dist/cjs.js?!./Modules/Media/Resources/assets/admin/sass/media-picker.scss":
/*!**********************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader!./node_modules/postcss-loader/src??ref--24-2!./node_modules/sass-loader/dist/cjs.js??ref--24-3!./Modules/Media/Resources/assets/admin/sass/media-picker.scss ***!
  \**********************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, ".file-manager-iframe {\n  width: 100%;\n  vertical-align: bottom;\n}\n\n.file-manager {\n  background: #f9f9f9;\n  margin-top: 20px;\n  overflow-x: auto;\n}\n.file-manager #notification-toast {\n  bottom: 0;\n}\n.file-manager .dataTable .btn {\n  padding: 10px 16px 8px;\n}\n.file-manager .dataTable .btn > i {\n  margin-top: 5px;\n}\n\n.media-picker-modal {\n  padding-right: 0 !important;\n  z-index: 1050;\n}\n.media-picker-modal > i {\n  margin-right: 5px;\n}\n.media-picker-modal .modal-dialog {\n  width: auto;\n  margin: 25px auto;\n}\n.media-picker-modal .modal-content {\n  margin: auto;\n  float: none;\n  border: 1px solid #d2d6de;\n  border-radius: 3px;\n}\n.media-picker-modal .modal-header {\n  padding: 6px 15px;\n  background: #f1f1f1;\n}\n.media-picker-modal .modal-header > .close {\n  margin-top: 5px;\n  -webkit-text-stroke: 0;\n  transition: 200ms;\n}\n.media-picker-modal .modal-body {\n  background: #f9f9f9;\n  padding: 15px 0;\n}\n.media-picker-modal .modal.fade .modal-dialog {\n  transform: scale(0.8);\n  opacity: 0;\n  transition: 200ms ease-in-out;\n}\n.media-picker-modal .modal.fade .modal-dialog.in .modal-dialog {\n  transform: scale(1);\n  opacity: 1;\n}\n\n@media screen and (max-width: 767px) {\n  .media-picker-modal .modal-dialog {\n    margin: 10px;\n  }\n}", ""]);

// exports


/***/ }),

/***/ "./node_modules/css-loader/lib/css-base.js":
/*!*************************************************!*\
  !*** ./node_modules/css-loader/lib/css-base.js ***!
  \*************************************************/
/*! no static exports found */
/***/ (function(module, exports) {

/*
	MIT License http://www.opensource.org/licenses/mit-license.php
	Author Tobias Koppers @sokra
*/
// css base code, injected by the css-loader
module.exports = function(useSourceMap) {
	var list = [];

	// return the list of modules as css string
	list.toString = function toString() {
		return this.map(function (item) {
			var content = cssWithMappingToString(item, useSourceMap);
			if(item[2]) {
				return "@media " + item[2] + "{" + content + "}";
			} else {
				return content;
			}
		}).join("");
	};

	// import a list of modules into the list
	list.i = function(modules, mediaQuery) {
		if(typeof modules === "string")
			modules = [[null, modules, ""]];
		var alreadyImportedModules = {};
		for(var i = 0; i < this.length; i++) {
			var id = this[i][0];
			if(typeof id === "number")
				alreadyImportedModules[id] = true;
		}
		for(i = 0; i < modules.length; i++) {
			var item = modules[i];
			// skip already imported module
			// this implementation is not 100% perfect for weird media query combinations
			//  when a module is imported multiple times with different media queries.
			//  I hope this will never occur (Hey this way we have smaller bundles)
			if(typeof item[0] !== "number" || !alreadyImportedModules[item[0]]) {
				if(mediaQuery && !item[2]) {
					item[2] = mediaQuery;
				} else if(mediaQuery) {
					item[2] = "(" + item[2] + ") and (" + mediaQuery + ")";
				}
				list.push(item);
			}
		}
	};
	return list;
};

function cssWithMappingToString(item, useSourceMap) {
	var content = item[1] || '';
	var cssMapping = item[3];
	if (!cssMapping) {
		return content;
	}

	if (useSourceMap && typeof btoa === 'function') {
		var sourceMapping = toComment(cssMapping);
		var sourceURLs = cssMapping.sources.map(function (source) {
			return '/*# sourceURL=' + cssMapping.sourceRoot + source + ' */'
		});

		return [content].concat(sourceURLs).concat([sourceMapping]).join('\n');
	}

	return [content].join('\n');
}

// Adapted from convert-source-map (MIT)
function toComment(sourceMap) {
	// eslint-disable-next-line no-undef
	var base64 = btoa(unescape(encodeURIComponent(JSON.stringify(sourceMap))));
	var data = 'sourceMappingURL=data:application/json;charset=utf-8;base64,' + base64;

	return '/*# ' + data + ' */';
}


/***/ }),

/***/ "./node_modules/style-loader/lib/addStyles.js":
/*!****************************************************!*\
  !*** ./node_modules/style-loader/lib/addStyles.js ***!
  \****************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

/*
	MIT License http://www.opensource.org/licenses/mit-license.php
	Author Tobias Koppers @sokra
*/

var stylesInDom = {};

var	memoize = function (fn) {
	var memo;

	return function () {
		if (typeof memo === "undefined") memo = fn.apply(this, arguments);
		return memo;
	};
};

var isOldIE = memoize(function () {
	// Test for IE <= 9 as proposed by Browserhacks
	// @see http://browserhacks.com/#hack-e71d8692f65334173fee715c222cb805
	// Tests for existence of standard globals is to allow style-loader
	// to operate correctly into non-standard environments
	// @see https://github.com/webpack-contrib/style-loader/issues/177
	return window && document && document.all && !window.atob;
});

var getTarget = function (target, parent) {
  if (parent){
    return parent.querySelector(target);
  }
  return document.querySelector(target);
};

var getElement = (function (fn) {
	var memo = {};

	return function(target, parent) {
                // If passing function in options, then use it for resolve "head" element.
                // Useful for Shadow Root style i.e
                // {
                //   insertInto: function () { return document.querySelector("#foo").shadowRoot }
                // }
                if (typeof target === 'function') {
                        return target();
                }
                if (typeof memo[target] === "undefined") {
			var styleTarget = getTarget.call(this, target, parent);
			// Special case to return head of iframe instead of iframe itself
			if (window.HTMLIFrameElement && styleTarget instanceof window.HTMLIFrameElement) {
				try {
					// This will throw an exception if access to iframe is blocked
					// due to cross-origin restrictions
					styleTarget = styleTarget.contentDocument.head;
				} catch(e) {
					styleTarget = null;
				}
			}
			memo[target] = styleTarget;
		}
		return memo[target]
	};
})();

var singleton = null;
var	singletonCounter = 0;
var	stylesInsertedAtTop = [];

var	fixUrls = __webpack_require__(/*! ./urls */ "./node_modules/style-loader/lib/urls.js");

module.exports = function(list, options) {
	if (typeof DEBUG !== "undefined" && DEBUG) {
		if (typeof document !== "object") throw new Error("The style-loader cannot be used in a non-browser environment");
	}

	options = options || {};

	options.attrs = typeof options.attrs === "object" ? options.attrs : {};

	// Force single-tag solution on IE6-9, which has a hard limit on the # of <style>
	// tags it will allow on a page
	if (!options.singleton && typeof options.singleton !== "boolean") options.singleton = isOldIE();

	// By default, add <style> tags to the <head> element
        if (!options.insertInto) options.insertInto = "head";

	// By default, add <style> tags to the bottom of the target
	if (!options.insertAt) options.insertAt = "bottom";

	var styles = listToStyles(list, options);

	addStylesToDom(styles, options);

	return function update (newList) {
		var mayRemove = [];

		for (var i = 0; i < styles.length; i++) {
			var item = styles[i];
			var domStyle = stylesInDom[item.id];

			domStyle.refs--;
			mayRemove.push(domStyle);
		}

		if(newList) {
			var newStyles = listToStyles(newList, options);
			addStylesToDom(newStyles, options);
		}

		for (var i = 0; i < mayRemove.length; i++) {
			var domStyle = mayRemove[i];

			if(domStyle.refs === 0) {
				for (var j = 0; j < domStyle.parts.length; j++) domStyle.parts[j]();

				delete stylesInDom[domStyle.id];
			}
		}
	};
};

function addStylesToDom (styles, options) {
	for (var i = 0; i < styles.length; i++) {
		var item = styles[i];
		var domStyle = stylesInDom[item.id];

		if(domStyle) {
			domStyle.refs++;

			for(var j = 0; j < domStyle.parts.length; j++) {
				domStyle.parts[j](item.parts[j]);
			}

			for(; j < item.parts.length; j++) {
				domStyle.parts.push(addStyle(item.parts[j], options));
			}
		} else {
			var parts = [];

			for(var j = 0; j < item.parts.length; j++) {
				parts.push(addStyle(item.parts[j], options));
			}

			stylesInDom[item.id] = {id: item.id, refs: 1, parts: parts};
		}
	}
}

function listToStyles (list, options) {
	var styles = [];
	var newStyles = {};

	for (var i = 0; i < list.length; i++) {
		var item = list[i];
		var id = options.base ? item[0] + options.base : item[0];
		var css = item[1];
		var media = item[2];
		var sourceMap = item[3];
		var part = {css: css, media: media, sourceMap: sourceMap};

		if(!newStyles[id]) styles.push(newStyles[id] = {id: id, parts: [part]});
		else newStyles[id].parts.push(part);
	}

	return styles;
}

function insertStyleElement (options, style) {
	var target = getElement(options.insertInto)

	if (!target) {
		throw new Error("Couldn't find a style target. This probably means that the value for the 'insertInto' parameter is invalid.");
	}

	var lastStyleElementInsertedAtTop = stylesInsertedAtTop[stylesInsertedAtTop.length - 1];

	if (options.insertAt === "top") {
		if (!lastStyleElementInsertedAtTop) {
			target.insertBefore(style, target.firstChild);
		} else if (lastStyleElementInsertedAtTop.nextSibling) {
			target.insertBefore(style, lastStyleElementInsertedAtTop.nextSibling);
		} else {
			target.appendChild(style);
		}
		stylesInsertedAtTop.push(style);
	} else if (options.insertAt === "bottom") {
		target.appendChild(style);
	} else if (typeof options.insertAt === "object" && options.insertAt.before) {
		var nextSibling = getElement(options.insertAt.before, target);
		target.insertBefore(style, nextSibling);
	} else {
		throw new Error("[Style Loader]\n\n Invalid value for parameter 'insertAt' ('options.insertAt') found.\n Must be 'top', 'bottom', or Object.\n (https://github.com/webpack-contrib/style-loader#insertat)\n");
	}
}

function removeStyleElement (style) {
	if (style.parentNode === null) return false;
	style.parentNode.removeChild(style);

	var idx = stylesInsertedAtTop.indexOf(style);
	if(idx >= 0) {
		stylesInsertedAtTop.splice(idx, 1);
	}
}

function createStyleElement (options) {
	var style = document.createElement("style");

	if(options.attrs.type === undefined) {
		options.attrs.type = "text/css";
	}

	if(options.attrs.nonce === undefined) {
		var nonce = getNonce();
		if (nonce) {
			options.attrs.nonce = nonce;
		}
	}

	addAttrs(style, options.attrs);
	insertStyleElement(options, style);

	return style;
}

function createLinkElement (options) {
	var link = document.createElement("link");

	if(options.attrs.type === undefined) {
		options.attrs.type = "text/css";
	}
	options.attrs.rel = "stylesheet";

	addAttrs(link, options.attrs);
	insertStyleElement(options, link);

	return link;
}

function addAttrs (el, attrs) {
	Object.keys(attrs).forEach(function (key) {
		el.setAttribute(key, attrs[key]);
	});
}

function getNonce() {
	if (false) {}

	return __webpack_require__.nc;
}

function addStyle (obj, options) {
	var style, update, remove, result;

	// If a transform function was defined, run it on the css
	if (options.transform && obj.css) {
	    result = typeof options.transform === 'function'
		 ? options.transform(obj.css) 
		 : options.transform.default(obj.css);

	    if (result) {
	    	// If transform returns a value, use that instead of the original css.
	    	// This allows running runtime transformations on the css.
	    	obj.css = result;
	    } else {
	    	// If the transform function returns a falsy value, don't add this css.
	    	// This allows conditional loading of css
	    	return function() {
	    		// noop
	    	};
	    }
	}

	if (options.singleton) {
		var styleIndex = singletonCounter++;

		style = singleton || (singleton = createStyleElement(options));

		update = applyToSingletonTag.bind(null, style, styleIndex, false);
		remove = applyToSingletonTag.bind(null, style, styleIndex, true);

	} else if (
		obj.sourceMap &&
		typeof URL === "function" &&
		typeof URL.createObjectURL === "function" &&
		typeof URL.revokeObjectURL === "function" &&
		typeof Blob === "function" &&
		typeof btoa === "function"
	) {
		style = createLinkElement(options);
		update = updateLink.bind(null, style, options);
		remove = function () {
			removeStyleElement(style);

			if(style.href) URL.revokeObjectURL(style.href);
		};
	} else {
		style = createStyleElement(options);
		update = applyToTag.bind(null, style);
		remove = function () {
			removeStyleElement(style);
		};
	}

	update(obj);

	return function updateStyle (newObj) {
		if (newObj) {
			if (
				newObj.css === obj.css &&
				newObj.media === obj.media &&
				newObj.sourceMap === obj.sourceMap
			) {
				return;
			}

			update(obj = newObj);
		} else {
			remove();
		}
	};
}

var replaceText = (function () {
	var textStore = [];

	return function (index, replacement) {
		textStore[index] = replacement;

		return textStore.filter(Boolean).join('\n');
	};
})();

function applyToSingletonTag (style, index, remove, obj) {
	var css = remove ? "" : obj.css;

	if (style.styleSheet) {
		style.styleSheet.cssText = replaceText(index, css);
	} else {
		var cssNode = document.createTextNode(css);
		var childNodes = style.childNodes;

		if (childNodes[index]) style.removeChild(childNodes[index]);

		if (childNodes.length) {
			style.insertBefore(cssNode, childNodes[index]);
		} else {
			style.appendChild(cssNode);
		}
	}
}

function applyToTag (style, obj) {
	var css = obj.css;
	var media = obj.media;

	if(media) {
		style.setAttribute("media", media)
	}

	if(style.styleSheet) {
		style.styleSheet.cssText = css;
	} else {
		while(style.firstChild) {
			style.removeChild(style.firstChild);
		}

		style.appendChild(document.createTextNode(css));
	}
}

function updateLink (link, options, obj) {
	var css = obj.css;
	var sourceMap = obj.sourceMap;

	/*
		If convertToAbsoluteUrls isn't defined, but sourcemaps are enabled
		and there is no publicPath defined then lets turn convertToAbsoluteUrls
		on by default.  Otherwise default to the convertToAbsoluteUrls option
		directly
	*/
	var autoFixUrls = options.convertToAbsoluteUrls === undefined && sourceMap;

	if (options.convertToAbsoluteUrls || autoFixUrls) {
		css = fixUrls(css);
	}

	if (sourceMap) {
		// http://stackoverflow.com/a/26603875
		css += "\n/*# sourceMappingURL=data:application/json;base64," + btoa(unescape(encodeURIComponent(JSON.stringify(sourceMap)))) + " */";
	}

	var blob = new Blob([css], { type: "text/css" });

	var oldSrc = link.href;

	link.href = URL.createObjectURL(blob);

	if(oldSrc) URL.revokeObjectURL(oldSrc);
}


/***/ }),

/***/ "./node_modules/style-loader/lib/urls.js":
/*!***********************************************!*\
  !*** ./node_modules/style-loader/lib/urls.js ***!
  \***********************************************/
/*! no static exports found */
/***/ (function(module, exports) {


/**
 * When source maps are enabled, `style-loader` uses a link element with a data-uri to
 * embed the css on the page. This breaks all relative urls because now they are relative to a
 * bundle instead of the current page.
 *
 * One solution is to only use full urls, but that may be impossible.
 *
 * Instead, this function "fixes" the relative urls to be absolute according to the current page location.
 *
 * A rudimentary test suite is located at `test/fixUrls.js` and can be run via the `npm test` command.
 *
 */

module.exports = function (css) {
  // get current location
  var location = typeof window !== "undefined" && window.location;

  if (!location) {
    throw new Error("fixUrls requires window.location");
  }

	// blank or null?
	if (!css || typeof css !== "string") {
	  return css;
  }

  var baseUrl = location.protocol + "//" + location.host;
  var currentDir = baseUrl + location.pathname.replace(/\/[^\/]*$/, "/");

	// convert each url(...)
	/*
	This regular expression is just a way to recursively match brackets within
	a string.

	 /url\s*\(  = Match on the word "url" with any whitespace after it and then a parens
	   (  = Start a capturing group
	     (?:  = Start a non-capturing group
	         [^)(]  = Match anything that isn't a parentheses
	         |  = OR
	         \(  = Match a start parentheses
	             (?:  = Start another non-capturing groups
	                 [^)(]+  = Match anything that isn't a parentheses
	                 |  = OR
	                 \(  = Match a start parentheses
	                     [^)(]*  = Match anything that isn't a parentheses
	                 \)  = Match a end parentheses
	             )  = End Group
              *\) = Match anything and then a close parens
          )  = Close non-capturing group
          *  = Match anything
       )  = Close capturing group
	 \)  = Match a close parens

	 /gi  = Get all matches, not the first.  Be case insensitive.
	 */
	var fixedCss = css.replace(/url\s*\(((?:[^)(]|\((?:[^)(]+|\([^)(]*\))*\))*)\)/gi, function(fullMatch, origUrl) {
		// strip quotes (if they exist)
		var unquotedOrigUrl = origUrl
			.trim()
			.replace(/^"(.*)"$/, function(o, $1){ return $1; })
			.replace(/^'(.*)'$/, function(o, $1){ return $1; });

		// already a full url? no change
		if (/^(#|data:|http:\/\/|https:\/\/|file:\/\/\/|\s*$)/i.test(unquotedOrigUrl)) {
		  return fullMatch;
		}

		// convert the url to a full url
		var newUrl;

		if (unquotedOrigUrl.indexOf("//") === 0) {
		  	//TODO: should we add protocol?
			newUrl = unquotedOrigUrl;
		} else if (unquotedOrigUrl.indexOf("/") === 0) {
			// path should be relative to the base url
			newUrl = baseUrl + unquotedOrigUrl; // already starts with '/'
		} else {
			// path should be relative to current directory
			newUrl = currentDir + unquotedOrigUrl.replace(/^\.\//, ""); // Strip leading './'
		}

		// send back the fixed url(...)
		return "url(" + JSON.stringify(newUrl) + ")";
	});

	// send back the fixed css
	return fixedCss;
};


/***/ }),

/***/ 7:
/*!***************************************************************!*\
  !*** multi ./Modules/Media/Resources/assets/admin/js/main.js ***!
  \***************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! /Applications/MAMP/htdocs/sharingGroup/samasung-store-web/Modules/Media/Resources/assets/admin/js/main.js */"./Modules/Media/Resources/assets/admin/js/main.js");


/***/ })

/******/ });
//# sourceMappingURL=media.js.map