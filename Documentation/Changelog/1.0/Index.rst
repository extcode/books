.. include:: ../../Includes.rst.txt

1.0 Changes
===========

**Table of contents**

.. contents::
   :local:
   :depth: 1

1.0.5
-----

Compatibility
~~~~~~~~~~~~~

*  Require typo3/cms-backend and typo3/cms-frontend, which books already uses (`#42 <https://github.com/extcode/books/pull/42>`__, `#44 <https://github.com/extcode/books/pull/44>`__)

Bugfixes
~~~~~~~~

*  Provide an own itemsProcFunc for the template layouts instead of the one of extcode/cart (`#42 <https://github.com/extcode/books/pull/42>`__)
*  Remove the import of the deleted TSconfig file (`#44 <https://github.com/extcode/books/pull/44>`__)

Tasks
~~~~~

*  Fix the package name in a file header (`#44 <https://github.com/extcode/books/pull/44>`__)

1.0.4
-----

Tasks
~~~~~

*  Check spelling with typos (`#35 <https://github.com/extcode/books/pull/35>`__)
*  List the changes of each release in the changelog

1.0.3
-----

Bugfixes
~~~~~~~~

*  Find the books of the given category in findDemanded() (`#18 <https://github.com/extcode/books/pull/18>`__)

Tasks
~~~~~

*  Run tests and linters via Build/Scripts (`#23 <https://github.com/extcode/books/pull/23>`__, `#25 <https://github.com/extcode/books/pull/25>`__)

1.0.2
-----

Bugfixes
~~~~~~~~

*  Skip objects that are not a category in CategoryRepository (`#12 <https://github.com/extcode/books/pull/12>`__)
*  Add missing colon to translation labels (`#12 <https://github.com/extcode/books/pull/12>`__)
*  Remove TCEforms and obsolete fields from FlexForms (`#13 <https://github.com/extcode/books/pull/13>`__)
*  Replace wrong extension key for translationKeyPrefix (`#15 <https://github.com/extcode/books/pull/15>`__)

1.0.1
-----

Bugfixes
~~~~~~~~

*  Cast itemsPerPage configuration to int (`#8 <https://github.com/extcode/books/pull/8>`__)

1.0.0
-----

Compatibility
~~~~~~~~~~~~~

*  TYPO3 ^13.4
*  PHP ~8.2.0 || ~8.3.0 || ~8.4.0 || ~8.5.0
