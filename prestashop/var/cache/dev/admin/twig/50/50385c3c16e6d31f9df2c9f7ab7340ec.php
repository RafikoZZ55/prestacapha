<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @PrestaShop/Admin/Component/LegacyLayout/quick_access.html.twig */
class __TwigTemplate_11582a7fc1c16d6d02741654624c37db extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Component/LegacyLayout/quick_access.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Component/LegacyLayout/quick_access.html.twig"));

        // line 5
        yield "<div id=\"header_quick\" class=\"component\">
  <div class=\"dropdown\" id=\"quick-access-container\">
    <button
      id=\"quick_select\"
      class=\"btn btn-link dropdown-toggle\"
      data-toggle=\"dropdown\"
    >";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Quick Access", [], "Admin.Navigation.Header"), "html", null, true);
        yield " <i class=\"material-icons\">arrow_drop_down</i></button>
    <ul class=\"dropdown-menu\">
      ";
        // line 13
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 13, $this->source); })()), "quickAccesses", [], "any", false, false, false, 13));
        foreach ($context['_seq'] as $context["_key"] => $context["quickAccess"]) {
            // line 14
            yield "        <li class=\"quick-row-link";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "active", [], "any", false, false, false, 14)) {
                yield " active";
            }
            yield "\">
          <a ";
            // line 15
            if (CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "class", [], "any", true, true, false, 15)) {
                yield "class=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "class", [], "any", false, false, false, 15), "html", null, true);
                yield "\"";
            }
            // line 16
            yield "          href=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "link", [], "any", false, false, false, 16), "html", null, true);
            yield "\" ";
            if (CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "new_window", [], "any", false, false, false, 16)) {
                yield "target=\"_blank\"";
            }
            // line 17
            yield "          data-item=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "name", [], "any", false, false, false, 17), "html", null, true);
            yield "\"
          >
            ";
            // line 19
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["quickAccess"], "name", [], "any", false, false, false, 19), "html", null, true);
            yield "
          </a>
        </li>
      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['quickAccess'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 23
        yield "
      <li class=\"divider\"></li>
      ";
        // line 25
        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 25, $this->source); })()), "activeQuickAccess", [], "any", false, false, false, 25)) {
            // line 26
            yield "      <li>
        <a id=\"quick-remove-link\" href=\"javascript:void(0);\" class=\"ajax-quick-link\" data-method=\"remove\"
           data-quicklink-id=\"";
            // line 28
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 28, $this->source); })()), "activeQuickAccess", [], "any", false, false, false, 28), "id_quick_access", [], "any", false, false, false, 28), "html", null, true);
            yield "\">
          <i class=\"material-icons\">remove_circle</i>
          ";
            // line 30
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Remove from Quick Access", [], "Admin.Navigation.Header"), "html", null, true);
            yield "
        </a>
      </li>
      ";
        } else {
            // line 34
            yield "      <li>
        <a id=\"quick-add-link\" href=\"javascript:void(0);\" class=\"ajax-quick-link\" data-method=\"add\">
          <i class=\"material-icons\">add_circle</i>
          ";
            // line 37
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Add current page to Quick Access", [], "Admin.Actions"), "html", null, true);
            yield "
        </a>
      </li>
      ";
        }
        // line 41
        yield "      <li>
        <a id=\"quick-manage-link\" href=\"";
        // line 42
        yield $this->extensions['PrestaShopBundle\Twig\Extension\PathExtension']->getLegacyPath("AdminQuickAccesses");
        yield "\">
        <i class=\"material-icons\">settings</i>
          ";
        // line 44
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Manage your quick accesses", [], "Admin.Navigation.Header"), "html", null, true);
        yield "
        </a>
      </li>
    </ul>
  </div>
</div>

<script>
  \$(function() {
    \$('.ajax-quick-link').on('click', function(e){
      e.preventDefault();

      var method = \$(this).data('method');

      if(method == 'add')
        var name = prompt('";
        // line 59
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Please name this shortcut:", [], "Admin.Navigation.Header"), "html", null, true);
        yield "', '";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 59, $this->source); })()), "currentPageTitle", [], "any", false, false, false, 59), "html", null, true);
        yield "');

      if(method == 'add' && name || method == 'remove')
      {
        \$.ajax({
          type: 'POST',
          headers: { \"cache-control\": \"no-cache\" },
          async: false,
          url: \"";
        // line 67
        yield $this->extensions['PrestaShopBundle\Twig\Extension\PathExtension']->getLegacyPath("AdminQuickAccesses", ["action" => "GetUrl", "rand" => Twig\Extension\CoreExtension::random($this->env->getCharset(), 1, 200), "ajax" => 1]);
        yield "\" + \"&method=\" + method + ( \$(this).data('quicklink-id') ? \"&id_quick_access=\" + \$(this).data('quicklink-id') : \"\"),
          data: {
            \"url\": \"";
        // line 69
        yield CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 69, $this->source); })()), "currentPageQuickAccessLink", [], "any", false, false, false, 69);
        yield "\",
            \"name\": name,
            \"icon\": \"";
        // line 71
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["this"]) || array_key_exists("this", $context) ? $context["this"] : (function () { throw new RuntimeError('Variable "this" does not exist.', 71, $this->source); })()), "currentPageIcon", [], "any", false, false, false, 71), "html", null, true);
        yield "\"
          },
          dataType: \"json\",
          success: function(data) {
            var quicklink_list ='';
            \$.each(data, function(index,value){
              if (typeof data[index]['name'] !== 'undefined')
                quicklink_list += '<li><a href=\"' + data[index]['link'] + '\">' + data[index]['name'] + '</a></li>';
            });

            if (typeof data['has_errors'] !== 'undefined' && data['has_errors'])
              \$.each(data, function(index, value)
              {
                if (typeof data[index] == 'string')
                  \$.growl.error({ title: \"\", message: data[index]});
              });
            else if (quicklink_list)
            {
              \$('#header_quick ul.dropdown-menu .divider').prevAll().remove();
              \$('#header_quick ul.dropdown-menu').prepend(quicklink_list);
              \$(e.target).remove();
              showSuccessMessage(update_success_msg);
            }
          }
        });
      }
    });
  });
</script>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PrestaShop/Admin/Component/LegacyLayout/quick_access.html.twig";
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
    public function getDebugInfo(): array
    {
        return array (  184 => 71,  179 => 69,  174 => 67,  161 => 59,  143 => 44,  138 => 42,  135 => 41,  128 => 37,  123 => 34,  116 => 30,  111 => 28,  107 => 26,  105 => 25,  101 => 23,  91 => 19,  85 => 17,  78 => 16,  72 => 15,  65 => 14,  61 => 13,  56 => 11,  48 => 5,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
 # For the full copyright and license information, please view the
 # docs/licenses/LICENSE.txt file that was distributed with this source code.
 #}
<div id=\"header_quick\" class=\"component\">
  <div class=\"dropdown\" id=\"quick-access-container\">
    <button
      id=\"quick_select\"
      class=\"btn btn-link dropdown-toggle\"
      data-toggle=\"dropdown\"
    >{{ 'Quick Access'|trans({}, 'Admin.Navigation.Header') }} <i class=\"material-icons\">arrow_drop_down</i></button>
    <ul class=\"dropdown-menu\">
      {% for quickAccess in this.quickAccesses %}
        <li class=\"quick-row-link{% if quickAccess.active %} active{% endif %}\">
          <a {% if quickAccess.class is defined %}class=\"{{ quickAccess.class }}\"{% endif %}
          href=\"{{ quickAccess.link }}\" {% if quickAccess.new_window %}target=\"_blank\"{% endif %}
          data-item=\"{{ quickAccess.name }}\"
          >
            {{ quickAccess.name }}
          </a>
        </li>
      {% endfor %}

      <li class=\"divider\"></li>
      {% if this.activeQuickAccess %}
      <li>
        <a id=\"quick-remove-link\" href=\"javascript:void(0);\" class=\"ajax-quick-link\" data-method=\"remove\"
           data-quicklink-id=\"{{ this.activeQuickAccess.id_quick_access }}\">
          <i class=\"material-icons\">remove_circle</i>
          {{ 'Remove from Quick Access'|trans({}, 'Admin.Navigation.Header') }}
        </a>
      </li>
      {% else %}
      <li>
        <a id=\"quick-add-link\" href=\"javascript:void(0);\" class=\"ajax-quick-link\" data-method=\"add\">
          <i class=\"material-icons\">add_circle</i>
          {{ 'Add current page to Quick Access'|trans({}, 'Admin.Actions') }}
        </a>
      </li>
      {% endif %}
      <li>
        <a id=\"quick-manage-link\" href=\"{{ legacy_path('AdminQuickAccesses') }}\">
        <i class=\"material-icons\">settings</i>
          {{ 'Manage your quick accesses'|trans({}, 'Admin.Navigation.Header') }}
        </a>
      </li>
    </ul>
  </div>
</div>

<script>
  \$(function() {
    \$('.ajax-quick-link').on('click', function(e){
      e.preventDefault();

      var method = \$(this).data('method');

      if(method == 'add')
        var name = prompt('{{ 'Please name this shortcut:'|trans({}, 'Admin.Navigation.Header') }}', '{{ this.currentPageTitle }}');

      if(method == 'add' && name || method == 'remove')
      {
        \$.ajax({
          type: 'POST',
          headers: { \"cache-control\": \"no-cache\" },
          async: false,
          url: \"{{ legacy_path('AdminQuickAccesses', {action: 'GetUrl', rand: random(1, 200), ajax: 1}) }}\" + \"&method=\" + method + ( \$(this).data('quicklink-id') ? \"&id_quick_access=\" + \$(this).data('quicklink-id') : \"\"),
          data: {
            \"url\": \"{{ this.currentPageQuickAccessLink|raw }}\",
            \"name\": name,
            \"icon\": \"{{ this.currentPageIcon }}\"
          },
          dataType: \"json\",
          success: function(data) {
            var quicklink_list ='';
            \$.each(data, function(index,value){
              if (typeof data[index]['name'] !== 'undefined')
                quicklink_list += '<li><a href=\"' + data[index]['link'] + '\">' + data[index]['name'] + '</a></li>';
            });

            if (typeof data['has_errors'] !== 'undefined' && data['has_errors'])
              \$.each(data, function(index, value)
              {
                if (typeof data[index] == 'string')
                  \$.growl.error({ title: \"\", message: data[index]});
              });
            else if (quicklink_list)
            {
              \$('#header_quick ul.dropdown-menu .divider').prevAll().remove();
              \$('#header_quick ul.dropdown-menu').prepend(quicklink_list);
              \$(e.target).remove();
              showSuccessMessage(update_success_msg);
            }
          }
        });
      }
    });
  });
</script>
", "@PrestaShop/Admin/Component/LegacyLayout/quick_access.html.twig", "/var/www/html/src/PrestaShopBundle/Resources/views/Admin/Component/LegacyLayout/quick_access.html.twig");
    }
}
