<!--
HOW TO USE THIS TEMPLATE (delete this comment once the page is finished)

This template documents one sanitizer, the class src/Attribute/@NAME@.php.
In the template itself, replace the NAME token (written between at signs) with
the class name; "phing doc:new" already does it.

1. Read the sanitizer class and its test first. The code is the source of truth:
   - precondition() gives the supported types and the values left untouched.
   - __construct() gives the parameters, their types, and their default values.
   - filter() gives the behaviour, the edge cases, and the exceptions.
2. Save the page as docs/CATEGORY/@NAME@.md, where CATEGORY is one of: Cast,
   Comparison, Letter-case, Numbers, Numeric-strings, Strings. "phing doc:new"
   creates the file directly in docs/, move it to its category.
3. Replace every {{PLACEHOLDER}}, follow the comment of each section, then
   delete all comments.
4. Keep all "##" headings, with the same names and in the same order. Do not add
   other headings.
5. Add a row for the sanitizer to the table of its category in docs/index.md,
   under "List of available sanitizers", in alphabetical order.
6. Add a link to this page in the "See also" section of the related pages.

Style:
- Simple and short English sentences, lines of 80 characters at most (except
  tables and links).
- PHP types are in italics in summaries (_string_), and in backticks in the
  "only works with" sentence (`string`).
- Admonitions use the MkDocs syntax (!!! note, !!! warning) with the content
  indented by 4 spaces. The GitHub syntax is not supported.

Before finishing:
- No placeholder and no comment is left in the page.
- Every row of the examples table was checked by running the sanitizer.
- "mkdocs build" succeeds (strict mode, broken links are errors).

Good pages to imitate: docs/Strings/Trim.md (parameters),
docs/Letter-case/Lowercase.md (no parameters), docs/Comparison/Clamp.md
(several types, admonitions, exceptions).
-->

# @NAME@

<!--
One sentence. Use the same description in docs/index.md and in the "See also"
section of other pages. Example: "Make a _string_ lowercase."
-->

@NAME@ - {{SUMMARY}}

<!--
List the types accepted by precondition(). Example: `int` and `float`.
If the accepted types depend on a parameter, replace the sentence with a table,
see docs/Comparison/Clamp.md.
-->

@NAME@ only works with {{SUPPORTED_TYPES}}, any other type is ignored.

<!--
Optional: behaviour the reader must know before using the sanitizer, such as
Unicode normalization, surprising results, or loss of idempotence. Use a short
paragraph, or an admonition for the important points. Delete if not needed.
-->

{{IMPORTANT_BEHAVIOUR}}

## Basic usage

<!--
One realistic class with one property. Use named arguments, and only the
required parameters. Keep the "Filter" alias. The property type must accept both
the input and the output of the sanitizer.
-->

```php
use Jawira\Sanitizer\Attribute as Filter;

class {{CLASS}} {
  #[Filter\@NAME@({{ARGUMENTS}})]
  public {{TYPE}} ${{PROPERTY}};
}
```

## Parameters

<!--
One dt/dd pair per constructor parameter, in the same order as the constructor.
Use HTML inside the list, Markdown is not parsed there.
- Required parameter: no "(optional)" and no default value.
- Optional parameter: "(optional)" and a last line with the default value.
- Enum parameter: give the full class name, and list every case in a ul, default
  value first.
Without parameters, replace the whole list with the sentence "No parameters."
If invalid parameters throw an exception, explain it after the list in a
warning admonition.
-->

<dl>
<dt><em>{{TYPE}}</em> <code>{{REQUIRED_PARAMETER}}</code>:</dt>
<dd>{{DESCRIPTION}}</dd>
<dt><em>{{TYPE}}</em> <code>{{OPTIONAL_PARAMETER}}</code> (optional):</dt>
<dd>
{{DESCRIPTION}}<br>
Default value is <em>{{DEFAULT}}</em>.
</dd>
<dt><em>{{ENUM}}</em> <code>{{ENUM_PARAMETER}}</code> (optional):</dt>
<dd>
Use enum <code>\Jawira\Sanitizer\Enums\{{ENUM}}</code> to {{PURPOSE}}.<br>
<ul>
<li><code>{{ENUM}}::{{CASE}}</code> - {{DESCRIPTION}} (default value).</li>
<li><code>{{ENUM}}::{{CASE}}</code> - {{DESCRIPTION}}</li>
</ul>
</dd>
</dl>

## Examples

<!--
A short introduction, then a single table for all the examples. No extra PHP
class, unless an input needs one (see docs/Cast/ToString.md).
- Wrap every cell in backticks and use valid PHP syntax, so "0", 0, and null are
  clearly different.
- Attribute column: no "Filter\" prefix, and no parentheses without arguments.
- Group rows by attribute: default parameters first, then one group for each
  useful variant.
- In the first group, put the changed values first, then at least one value left
  untouched: already clean, wrong type, or null.
- Write invisible or ambiguous characters as escapes in double quotes: "\t",
  "\u{00A0}", "e\u{0301}". Avoid consecutive spaces, browsers collapse them.
- Escape the pipe character inside cells with a backslash.
- Never guess an output, run the sanitizer.
-->

{{EXAMPLES_INTRODUCTION}}

| Attribute                  | Input             | Output            |
|----------------------------|-------------------|-------------------|
| `#[@NAME@]`                | `{{DIRTY_VALUE}}` | `{{CLEAN_VALUE}}` |
| `#[@NAME@]`                | `{{CLEAN_VALUE}}` | `{{CLEAN_VALUE}}` |
| `#[@NAME@]`                | `null`            | `null`            |
| `#[@NAME@({{ARGUMENTS}})]` | `{{DIRTY_VALUE}}` | `{{CLEAN_VALUE}}` |

## See also

<!--
Related sanitizers: opposite, alternative, or often used together. Use relative
links, for example Uppercase.md or ../Strings/Trim.md, and copy the summary of
the linked page. If there is none, replace the list with a single "\-".
-->

* [{{SANITIZER}}]({{RELATIVE_PATH}}) - {{SUMMARY_OF_LINKED_PAGE}}
