.. include:: ../../Includes.rst.txt

2.0 Changes
===========

**Table of contents**

.. contents::
   :local:
   :depth: 1

2.0.5
-----

Compatibility
~~~~~~~~~~~~~

*  Require typo3/cms-backend and typo3/cms-frontend, which books already uses (`#41 <https://github.com/extcode/books/pull/41>`__, `#43 <https://github.com/extcode/books/pull/43>`__)

Bugfixes
~~~~~~~~

*  Provide an own itemsProcFunc for the template layouts instead of the one of extcode/cart (`#41 <https://github.com/extcode/books/pull/41>`__)
*  Remove the import of the deleted TSconfig file (`#43 <https://github.com/extcode/books/pull/43>`__)
*  Use the existing label for the endtime field of a book (`#43 <https://github.com/extcode/books/pull/43>`__)

Tasks
~~~~~

*  Fix the package name in a file header (`#43 <https://github.com/extcode/books/pull/43>`__)

2.0.4
-----

Tasks
~~~~~

*  List the changes of each release in the changelog

2.0.3
-----

Bugfixes
~~~~~~~~

*  Inject the CacheManager into the DataHandler hook (`#37 <https://github.com/extcode/books/pull/37>`__)

Tasks
~~~~~

*  Check spelling with typos (`#34 <https://github.com/extcode/books/pull/34>`__)

2.0.2
-----

Bugfixes
~~~~~~~~

*  Find the books of the given category in findDemanded() (`#17 <https://github.com/extcode/books/pull/17>`__)

Tasks
~~~~~

*  Run tests and linters via Build/Scripts (`#21 <https://github.com/extcode/books/pull/21>`__, `#24 <https://github.com/extcode/books/pull/24>`__)

2.0.1
-----

Compatibility
~~~~~~~~~~~~~

*  TYPO3 ^14.3 (was ^14.1)

Bugfixes
~~~~~~~~

*  Skip objects that are not a category in CategoryRepository (`#16 <https://github.com/extcode/books/pull/16>`__)

2.0.0
-----

Compatibility
~~~~~~~~~~~~~

*  TYPO3 ^14.1 (was ^13.4)

Bugfixes
~~~~~~~~

*  Cast itemsPerPage configuration to int (`#7 <https://github.com/extcode/books/pull/7>`__)
