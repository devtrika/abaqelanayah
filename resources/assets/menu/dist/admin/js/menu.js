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
/******/ 	return __webpack_require__(__webpack_require__.s = 8);
/******/ })
/************************************************************************/
/******/ ({

/***/ "./Modules/Menu/Resources/assets/admin/js/main.js":
/*!********************************************************!*\
  !*** ./Modules/Menu/Resources/assets/admin/js/main.js ***!
  \********************************************************/
/*! no exports provided */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
!(function webpackMissingModule() { var e = new Error("Cannot find module 'nestable2'"); e.code = 'MODULE_NOT_FOUND'; throw e; }());

window.admin.removeSubmitButtonOffsetOn('#image');
$('#type').on('change', function (e) {
  $('.link-field').addClass('hide');
  $(".".concat(e.currentTarget.value, "-field")).removeClass('hide');
});
$('.dd').nestable({
  maxDepth: 15
});
$('.dd').on('change', function () {
  $.ajax({
    type: 'PUT',
    url: route('admin.menus.items.order.update'),
    contentType: 'application/json; charset=utf-8',
    data: JSON.stringify($('.dd').nestable('serialize')[0]),
    success: function (_success) {
      function success() {
        return _success.apply(this, arguments);
      }

      success.toString = function () {
        return _success.toString();
      };

      return success;
    }(function () {
      success(trans('menu::messages.menu_items_order_updated'));
    }),
    error: function (_error) {
      function error(_x) {
        return _error.apply(this, arguments);
      }

      error.toString = function () {
        return _error.toString();
      };

      return error;
    }(function (xhr) {
      error(xhr.responseJSON.message);
    })
  });
});
var id;
var confirmationModal = $('#confirmation-modal');
$('.delete-menu-item').on('click', function (e) {
  id = $(e.currentTarget).closest('.dd-item').data('id');
  confirmationModal.modal('show');
});
confirmationModal.find('form').on('submit', function (e) {
  e.preventDefault();
  confirmationModal.modal('hide');
  $.ajax({
    type: 'DELETE',
    url: route('admin.menus.items.destroy', id),
    success: function (_success2) {
      function success() {
        return _success2.apply(this, arguments);
      }

      success.toString = function () {
        return _success2.toString();
      };

      return success;
    }(function () {
      success(trans('menu::messages.menu_item_deleted'));
      $(".dd-item[data-id=\"".concat(id, "\"]")).fadeOut();
    }),
    error: function (_error2) {
      function error(_x2) {
        return _error2.apply(this, arguments);
      }

      error.toString = function () {
        return _error2.toString();
      };

      return error;
    }(function (xhr) {
      error(xhr.responseJSON.message);
    })
  });
});

/***/ }),

/***/ 8:
/*!**************************************************************!*\
  !*** multi ./Modules/Menu/Resources/assets/admin/js/main.js ***!
  \**************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

module.exports = __webpack_require__(/*! /Applications/MAMP/htdocs/sharingGroup/samasung-store-web/Modules/Menu/Resources/assets/admin/js/main.js */"./Modules/Menu/Resources/assets/admin/js/main.js");


/***/ })

/******/ });
//# sourceMappingURL=menu.js.map