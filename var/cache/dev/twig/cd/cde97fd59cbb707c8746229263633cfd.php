<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @UXToolkit/doc/_api_reference.md.twig */
class __TwigTemplate_64dd90d06f5f430eb5ec608a0ab98df8 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@UXToolkit/doc/_api_reference.md.twig"));

        // line 1
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["api_reference"]) || array_key_exists("api_reference", $context) ? $context["api_reference"] : (function () { throw new RuntimeError('Variable "api_reference" does not exist.', 1, $this->source); })()));
        foreach ($context['_seq'] as $context["component_name"] => $context["ref"]) {
            // line 2
            yield "### `";
            yield "<";
            yield "twig:";
            yield (string) $this->escaper->escape($context["component_name"], "html", null, true);
            yield ">";
            yield "`
";
            // line 3
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "props", [], "any", false, false, false, 3))) {
                // line 4
                yield "
";
                // line 5
                if (("markdown" == (isset($context["format"]) || array_key_exists("format", $context) ? $context["format"] : (function () { throw new RuntimeError('Variable "format" does not exist.', 5, $this->source); })()))) {
                    // line 6
                    yield "| Prop | Type | Default | Description |
|:-----|:-----|:--------|:------------|
";
                    // line 8
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "props", [], "any", false, false, false, 8));
                    foreach ($context['_seq'] as $context["_key"] => $context["prop"]) {
                        // line 9
                        yield "| `";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "name", [], "any", false, false, false, 9), "html", null, true);
                        yield "` | `";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "type", [], "any", false, false, false, 9), ["|" => "\\|"]);
                        yield "` | ";
                        yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "default", [], "any", false, false, false, 9))) ? ((("`" . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "default", [], "any", false, false, false, 9), ["|" => "\\|"])) . "`")) : ("-"));
                        yield " | ";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "description", [], "any", false, false, false, 9), ["|" => "\\|"]);
                        yield " |
";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['prop'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                } else {
                    // line 12
                    yield "| Prop | Type | Default |
|:-----|:-----|:--------|
";
                    // line 14
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "props", [], "any", false, false, false, 14));
                    foreach ($context['_seq'] as $context["_key"] => $context["prop"]) {
                        // line 15
                        yield "| `";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "name", [], "any", false, false, false, 15), "html", null, true);
                        yield "`";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "description", [], "any", false, false, false, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "&nbsp;(?)[";
                            yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "description", [], "any", false, false, false, 15), ["|" => "\\|"]);
                            yield "]";
                        }
                        yield " | `";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "type", [], "any", false, false, false, 15), ["|" => "\\|"]);
                        yield "` | ";
                        yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "default", [], "any", false, false, false, 15))) ? ((("`" . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["prop"], "default", [], "any", false, false, false, 15), ["|" => "\\|"])) . "`")) : ("-"));
                        yield " |
";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['prop'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                }
            }
            // line 19
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "blocks", [], "any", false, false, false, 19))) {
                // line 20
                yield "
| Block | Description |
|:------|:------------|
";
                // line 23
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "blocks", [], "any", false, false, false, 23));
                foreach ($context['_seq'] as $context["_key"] => $context["block"]) {
                    // line 24
                    yield "| `";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["block"], "name", [], "any", false, false, false, 24), "html", null, true);
                    yield "` | ";
                    yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["block"], "description", [], "any", false, false, false, 24), ["|" => "\\|"]);
                    yield " |
";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['block'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['component_name'], $context['ref'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        // line 28
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["stimulus_reference"]) || array_key_exists("stimulus_reference", $context) ? $context["stimulus_reference"] : (function () { throw new RuntimeError('Variable "stimulus_reference" does not exist.', 28, $this->source); })()));
        foreach ($context['_seq'] as $context["identifier"] => $context["ref"]) {
            // line 29
            yield "### `data-controller=\"";
            yield (string) $this->escaper->escape($context["identifier"], "html", null, true);
            yield "\"`
";
            // line 30
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "values", [], "any", false, false, false, 30))) {
                // line 31
                yield "
";
                // line 32
                if (("markdown" == (isset($context["format"]) || array_key_exists("format", $context) ? $context["format"] : (function () { throw new RuntimeError('Variable "format" does not exist.', 32, $this->source); })()))) {
                    // line 33
                    yield "| Value | Type | Default | Description |
|:------|:-----|:--------|:------------|
";
                    // line 35
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "values", [], "any", false, false, false, 35));
                    foreach ($context['_seq'] as $context["_key"] => $context["value"]) {
                        // line 36
                        yield "| `";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "attribute", [], "any", false, false, false, 36), "html", null, true);
                        yield "` | `";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "type", [], "any", false, false, false, 36), ["|" => "\\|"]);
                        yield "` | ";
                        yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["value"], "default", [], "any", false, false, false, 36))) ? ((("`" . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "default", [], "any", false, false, false, 36), ["|" => "\\|"])) . "`")) : ("-"));
                        yield " | ";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "description", [], "any", false, false, false, 36), ["|" => "\\|"]);
                        yield " |
";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                } else {
                    // line 39
                    yield "| Value | Type | Default |
|:------|:-----|:--------|
";
                    // line 41
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "values", [], "any", false, false, false, 41));
                    foreach ($context['_seq'] as $context["_key"] => $context["value"]) {
                        // line 42
                        yield "| `";
                        yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "attribute", [], "any", false, false, false, 42), "html", null, true);
                        yield "`";
                        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["value"], "description", [], "any", false, false, false, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                            yield "&nbsp;(?)[";
                            yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "description", [], "any", false, false, false, 42), ["|" => "\\|"]);
                            yield "]";
                        }
                        yield " | `";
                        yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "type", [], "any", false, false, false, 42), ["|" => "\\|"]);
                        yield "` | ";
                        yield (string) (( !(null === CoreExtension::getAttribute($this->env, $this->source, $context["value"], "default", [], "any", false, false, false, 42))) ? ((("`" . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["value"], "default", [], "any", false, false, false, 42), ["|" => "\\|"])) . "`")) : ("-"));
                        yield " |
";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['value'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent);
                    $context += $_parent;
                }
            }
            // line 46
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "targets", [], "any", false, false, false, 46))) {
                // line 47
                yield "
| Target | Description |
|:-------|:------------|
";
                // line 50
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "targets", [], "any", false, false, false, 50));
                foreach ($context['_seq'] as $context["_key"] => $context["target"]) {
                    // line 51
                    yield "| `";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["target"], "name", [], "any", false, false, false, 51), "html", null, true);
                    yield "` | ";
                    yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["target"], "description", [], "any", false, false, false, 51), ["|" => "\\|"]);
                    yield " |
";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['target'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
            }
            // line 54
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "classes", [], "any", false, false, false, 54))) {
                // line 55
                yield "
| Class | Description |
|:------|:------------|
";
                // line 58
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "classes", [], "any", false, false, false, 58));
                foreach ($context['_seq'] as $context["_key"] => $context["class"]) {
                    // line 59
                    yield "| `";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["class"], "attribute", [], "any", false, false, false, 59), "html", null, true);
                    yield "` | ";
                    yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["class"], "description", [], "any", false, false, false, 59), ["|" => "\\|"]);
                    yield " |
";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['class'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
            }
            // line 62
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "outlets", [], "any", false, false, false, 62))) {
                // line 63
                yield "
| Outlet | Description |
|:-------|:------------|
";
                // line 66
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "outlets", [], "any", false, false, false, 66));
                foreach ($context['_seq'] as $context["_key"] => $context["outlet"]) {
                    // line 67
                    yield "| `";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["outlet"], "attribute", [], "any", false, false, false, 67), "html", null, true);
                    yield "` | ";
                    yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["outlet"], "description", [], "any", false, false, false, 67), ["|" => "\\|"]);
                    yield " |
";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['outlet'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
            }
            // line 70
            if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "actions", [], "any", false, false, false, 70))) {
                // line 71
                yield "
| Action | Description |
|:-------|:------------|
";
                // line 74
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["ref"], "actions", [], "any", false, false, false, 74));
                foreach ($context['_seq'] as $context["_key"] => $context["action"]) {
                    // line 75
                    yield "| `";
                    yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "name", [], "any", false, false, false, 75), "html", null, true);
                    yield "` | ";
                    yield (string) Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["action"], "description", [], "any", false, false, false, 75), ["|" => "\\|"]);
                    yield " |
";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['action'], $context['_parent']);
                $context = array_intersect_key($context, $_parent);
                $context += $_parent;
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['identifier'], $context['ref'], $context['_parent']);
        $context = array_intersect_key($context, $_parent);
        $context += $_parent;
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@UXToolkit/doc/_api_reference.md.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  307 => 75,  303 => 74,  298 => 71,  296 => 70,  283 => 67,  279 => 66,  274 => 63,  272 => 62,  259 => 59,  255 => 58,  250 => 55,  248 => 54,  235 => 51,  231 => 50,  226 => 47,  224 => 46,  202 => 42,  198 => 41,  194 => 39,  177 => 36,  173 => 35,  169 => 33,  167 => 32,  164 => 31,  162 => 30,  157 => 29,  153 => 28,  135 => 24,  131 => 23,  126 => 20,  124 => 19,  102 => 15,  98 => 14,  94 => 12,  77 => 9,  73 => 8,  69 => 6,  67 => 5,  64 => 4,  62 => 3,  54 => 2,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% for component_name, ref in api_reference %}
### `{{ \x27<\x27 }}twig:{{ component_name }}{{ \x27>\x27 }}`
{% if ref.props is not empty %}

{% if \x27markdown\x27 == format %}
| Prop | Type | Default | Description |
|:-----|:-----|:--------|:------------|
{% for prop in ref.props %}
| `{{ prop.name }}` | `{{ prop.type|replace({\x27|\x27: \x27\\\\|\x27})|raw }}` | {{ (prop.default is not null ? \x27`\x27 ~ prop.default|replace({\x27|\x27: \x27\\\\|\x27}) ~ \x27`\x27 : \x27-\x27)|raw }} | {{ prop.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% else %}
| Prop | Type | Default |
|:-----|:-----|:--------|
{% for prop in ref.props %}
| `{{ prop.name }}`{% if prop.description %}&nbsp;(?)[{{ prop.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }}]{% endif %} | `{{ prop.type|replace({\x27|\x27: \x27\\\\|\x27})|raw }}` | {{ (prop.default is not null ? \x27`\x27 ~ prop.default|replace({\x27|\x27: \x27\\\\|\x27}) ~ \x27`\x27 : \x27-\x27)|raw }} |
{% endfor %}
{% endif %}
{% endif %}
{% if ref.blocks is not empty %}

| Block | Description |
|:------|:------------|
{% for block in ref.blocks %}
| `{{ block.name }}` | {{ block.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% endif %}
{% endfor %}
{% for identifier, ref in stimulus_reference %}
### `data-controller=\"{{ identifier }}\"`
{% if ref.values is not empty %}

{% if \x27markdown\x27 == format %}
| Value | Type | Default | Description |
|:------|:-----|:--------|:------------|
{% for value in ref.values %}
| `{{ value.attribute }}` | `{{ value.type|replace({\x27|\x27: \x27\\\\|\x27})|raw }}` | {{ (value.default is not null ? \x27`\x27 ~ value.default|replace({\x27|\x27: \x27\\\\|\x27}) ~ \x27`\x27 : \x27-\x27)|raw }} | {{ value.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% else %}
| Value | Type | Default |
|:------|:-----|:--------|
{% for value in ref.values %}
| `{{ value.attribute }}`{% if value.description %}&nbsp;(?)[{{ value.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }}]{% endif %} | `{{ value.type|replace({\x27|\x27: \x27\\\\|\x27})|raw }}` | {{ (value.default is not null ? \x27`\x27 ~ value.default|replace({\x27|\x27: \x27\\\\|\x27}) ~ \x27`\x27 : \x27-\x27)|raw }} |
{% endfor %}
{% endif %}
{% endif %}
{% if ref.targets is not empty %}

| Target | Description |
|:-------|:------------|
{% for target in ref.targets %}
| `{{ target.name }}` | {{ target.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% endif %}
{% if ref.classes is not empty %}

| Class | Description |
|:------|:------------|
{% for class in ref.classes %}
| `{{ class.attribute }}` | {{ class.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% endif %}
{% if ref.outlets is not empty %}

| Outlet | Description |
|:-------|:------------|
{% for outlet in ref.outlets %}
| `{{ outlet.attribute }}` | {{ outlet.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% endif %}
{% if ref.actions is not empty %}

| Action | Description |
|:-------|:------------|
{% for action in ref.actions %}
| `{{ action.name }}` | {{ action.description|replace({\x27|\x27: \x27\\\\|\x27})|raw }} |
{% endfor %}
{% endif %}
{% endfor %}
", "@UXToolkit/doc/_api_reference.md.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\ux-toolkit\\templates\\doc\\_api_reference.md.twig");
    }
}
