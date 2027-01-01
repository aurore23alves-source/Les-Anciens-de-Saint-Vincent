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

/* base.html.twig */
class __TwigTemplate_4956f3616c9aef1b8c7372b83c03b79b extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<body>

    <header class=\"border-b\">
        <nav class=\"max-w-7xl mx-auto flex flex-wrap items-center
                    justify-between p-4 gap-4\">

            <a href=\"";
        // line 7
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">
                Les Anciens de Saint-Vincent
            </a>

            <div class=\"flex flex-wrap items-center gap-6\">

                <a href=\"";
        // line 13
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">Accueil</a>

                <a href=\"";
        // line 15
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_offer_index");
        yield "\">Offres</a>

                <a href=\"/connexion\">Se connecter</a>

                <a href=\"/inscription\">Rejoindre le réseau</a>

            </div>

        </nav>
    </header>

    <main>
        ";
        // line 27
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 28
        yield "    </main>

    <footer class=\"border-t p-6\">

        <p>Les Anciens de Saint-Vincent</p>

        <a href=\"/mentions-legales\">Mentions légales</a>

        <a href=\"/mentions-legales#confidentialite\">
            Confidentialité
        </a>

        <a href=\"/mentions-legales#accessibilite\">
            Accessibilité
        </a>

    </footer>

</body>";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    // line 27
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  113 => 27,  87 => 28,  85 => 27,  70 => 15,  65 => 13,  56 => 7,  48 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<body>

    <header class=\"border-b\">
        <nav class=\"max-w-7xl mx-auto flex flex-wrap items-center
                    justify-between p-4 gap-4\">

            <a href=\"{{ path(\x27app_home\x27) }}\">
                Les Anciens de Saint-Vincent
            </a>

            <div class=\"flex flex-wrap items-center gap-6\">

                <a href=\"{{ path(\x27app_home\x27) }}\">Accueil</a>

                <a href=\"{{ path(\x27app_offer_index\x27) }}\">Offres</a>

                <a href=\"/connexion\">Se connecter</a>

                <a href=\"/inscription\">Rejoindre le réseau</a>

            </div>

        </nav>
    </header>

    <main>
        {% block body %}{% endblock %}
    </main>

    <footer class=\"border-t p-6\">

        <p>Les Anciens de Saint-Vincent</p>

        <a href=\"/mentions-legales\">Mentions légales</a>

        <a href=\"/mentions-legales#confidentialite\">
            Confidentialité
        </a>

        <a href=\"/mentions-legales#accessibilite\">
            Accessibilité
        </a>

    </footer>

</body>", "base.html.twig", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\templates\\base.html.twig");
    }
}
