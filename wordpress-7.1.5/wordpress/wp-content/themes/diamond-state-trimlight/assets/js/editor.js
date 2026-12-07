(function () {
  const { registerBlockType, getBlockType } = wp.blocks;
  const { createElement: h, Fragment } = wp.element;
  const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } = wp.blockEditor;
  const { PanelBody, TextControl, TextareaControl, Button } = wp.components;
  const ServerSideRender = (wp.serverSideRender && (wp.serverSideRender.default || wp.serverSideRender)) || null;
  const defaults = window.dslDefaults || {};

  const controlProps = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

  const blocks = [
    {
      name: "dsl/site-header",
      title: "Site Header",
      icon: "menu",
      description: "Rainbow bar, logo, navigation, phone, and quote button.",
      defaults: "header",
      fields: [
        { key: "logoUrl", label: "Logo", type: "image" },
        { key: "logoAlt", label: "Logo alt text" },
        { key: "phone", label: "Phone" },
        { key: "quoteLabel", label: "Button label" },
        { key: "quoteUrl", label: "Button link" },
      ],
      repeaters: [
        { key: "links", label: "Menu links", fields: [
          { key: "label", label: "Label" },
          { key: "url", label: "Link" },
        ] },
      ],
    },
    {
      name: "dsl/hero",
      title: "Hero Slider",
      icon: "images-alt2",
      description: "Homepage slideshow with headline, quote button, and phone.",
      defaults: "hero",
      fields: [
        { key: "heading", label: "Heading", type: "textarea" },
        { key: "text", label: "Text", type: "textarea" },
        { key: "quoteLabel", label: "Button label" },
        { key: "quoteUrl", label: "Button link" },
        { key: "phone", label: "Phone" },
      ],
      repeaters: [
        { key: "slides", label: "Slides", fields: [
          { key: "url", label: "Image", type: "image" },
          { key: "title", label: "Title" },
          { key: "tag", label: "Tag" },
        ] },
      ],
    },
    {
      name: "dsl/points",
      title: "Feature Points",
      icon: "grid-view",
      description: "Three reasons cards, such as What you get.",
      defaults: "points",
      fields: [{ key: "heading", label: "Heading" }],
      repeaters: [
        { key: "items", label: "Cards", fields: [
          { key: "title", label: "Title" },
          { key: "text", label: "Text", type: "textarea" },
        ] },
      ],
    },
    {
      name: "dsl/split",
      title: "Image and Text",
      icon: "columns",
      description: "Photo beside a heading and paragraphs.",
      defaults: "split",
      fields: [
        { key: "imageUrl", label: "Image", type: "image" },
        { key: "imageAlt", label: "Image description" },
        { key: "heading", label: "Heading" },
        { key: "body", label: "Text", type: "textarea", help: "Leave a blank line between paragraphs." },
      ],
    },
    {
      name: "dsl/work-grid",
      title: "Project Grid",
      icon: "format-gallery",
      description: "A short grid of installs that links to the portfolio.",
      defaults: "work",
      fields: [
        { key: "heading", label: "Heading" },
        { key: "linkLabel", label: "Link label" },
        { key: "linkUrl", label: "Link" },
      ],
      repeaters: [
        { key: "items", label: "Projects", fields: [
          { key: "url", label: "Image", type: "image" },
          { key: "title", label: "Title" },
          { key: "href", label: "Link" },
        ] },
      ],
    },
    {
      name: "dsl/quote-band",
      title: "Testimonial",
      icon: "format-quote",
      description: "Quote over a full-width photo.",
      defaults: "quote",
      fields: [
        { key: "quote", label: "Quote", type: "textarea" },
        { key: "attribution", label: "Attribution" },
        { key: "imageUrl", label: "Background image", type: "image" },
      ],
    },
    {
      name: "dsl/faq",
      title: "Questions",
      icon: "editor-help",
      description: "Intro, contact button, and a list of questions.",
      defaults: "faq",
      fields: [
        { key: "heading", label: "Heading" },
        { key: "intro", label: "Intro", type: "textarea" },
        { key: "buttonLabel", label: "Button label" },
        { key: "buttonUrl", label: "Button link" },
      ],
      repeaters: [
        { key: "items", label: "Questions", fields: [
          { key: "q", label: "Question" },
          { key: "a", label: "Answer", type: "textarea" },
        ] },
      ],
    },
    {
      name: "dsl/cta",
      title: "Call to Action",
      icon: "megaphone",
      description: "Green closing band with a quote button and phone.",
      defaults: "cta",
      fields: [
        { key: "heading", label: "Heading" },
        { key: "text", label: "Text" },
        { key: "buttonLabel", label: "Button label" },
        { key: "buttonUrl", label: "Button link" },
        { key: "phone", label: "Phone" },
      ],
    },
    {
      name: "dsl/page-hero",
      title: "Page Hero",
      icon: "cover-image",
      description: "Interior page photo with a title and short line.",
      defaults: "pageHero",
      fields: [
        { key: "imageUrl", label: "Background image", type: "image" },
        { key: "title", label: "Title", type: "textarea" },
        { key: "subtitle", label: "Subtitle", type: "textarea" },
      ],
    },
    {
      name: "dsl/portfolio",
      title: "Portfolio Gallery",
      icon: "portfolio",
      description: "Filterable installs with a large photo viewer.",
      defaults: "portfolio",
      fields: [
        { key: "ctaHeading", label: "Closing heading" },
        { key: "ctaText", label: "Closing text", type: "textarea" },
        { key: "ctaLabel", label: "Button label" },
        { key: "ctaUrl", label: "Button link" },
      ],
      repeaters: [
        { key: "items", label: "Projects", fields: [
          { key: "url", label: "Grid image", type: "image" },
          { key: "full", label: "Large image", type: "image" },
          { key: "title", label: "Title" },
          { key: "tag", label: "Category" },
        ] },
      ],
    },
    {
      name: "dsl/contact",
      title: "Contact Section",
      icon: "email",
      description: "Contact details and the message form.",
      defaults: "contact",
      fields: [
        { key: "imageUrl", label: "Image", type: "image" },
        { key: "imageAlt", label: "Image description" },
        { key: "leadTitle", label: "Lead heading" },
        { key: "leadBefore", label: "Lead text", type: "textarea" },
        { key: "phone", label: "Phone" },
        { key: "quoteLabel", label: "Button label" },
        { key: "quoteUrl", label: "Button link" },
        { key: "email", label: "Email", help: "Shown on the page and used for form messages after you update the page." },
        { key: "facebookLabel", label: "Facebook label" },
        { key: "facebookUrl", label: "Facebook link" },
        { key: "instagramLabel", label: "Instagram label" },
        { key: "instagramUrl", label: "Instagram link" },
        { key: "formHeading", label: "Form heading" },
        { key: "thanksHeading", label: "Thank-you heading" },
        { key: "thanksText", label: "Thank-you text", type: "textarea" },
        { key: "anotherLabel", label: "Send-another label" },
      ],
      repeaters: [
        { key: "info", label: "Details", fields: [
          { key: "label", label: "Label" },
          { key: "value", label: "Value" },
          { key: "href", label: "Link", help: "Leave blank for plain text. Use mailto: or tel: when it should be a link." },
        ] },
      ],
    },
    {
      name: "dsl/site-footer",
      title: "Site Footer",
      icon: "admin-site-alt3",
      description: "Logo, address, phone, links, and quote button.",
      defaults: "footer",
      fields: [
        { key: "logoUrl", label: "Logo", type: "image" },
        { key: "logoAlt", label: "Logo alt text" },
        { key: "blurb", label: "Blurb", type: "textarea" },
        { key: "phoneHeading", label: "Phone heading" },
        { key: "address", label: "Address", type: "textarea" },
        { key: "phone", label: "Phone" },
        { key: "email", label: "Email" },
        { key: "facebookLabel", label: "Facebook label" },
        { key: "facebookUrl", label: "Facebook link" },
        { key: "instagramLabel", label: "Instagram label" },
        { key: "instagramUrl", label: "Instagram link" },
        { key: "quoteLabel", label: "Button label" },
        { key: "quoteUrl", label: "Button link" },
        { key: "copyright", label: "Copyright text", help: "The year is added automatically." },
      ],
      repeaters: [
        { key: "links", label: "Links", fields: [
          { key: "label", label: "Label" },
          { key: "url", label: "Link" },
        ] },
      ],
    },
    {
      name: "dsl/message",
      title: "Message",
      icon: "info",
      description: "A short note with a button, used for the missing-page screen.",
      defaults: "message",
      fields: [
        { key: "title", label: "Title" },
        { key: "text", label: "Text", type: "textarea" },
        { key: "buttonLabel", label: "Button label" },
        { key: "buttonUrl", label: "Button link" },
        { key: "phone", label: "Phone" },
      ],
    },
  ];

  function clone(value) {
    return JSON.parse(JSON.stringify(value));
  }

  function attributesFrom(values) {
    const attributes = {};
    Object.keys(values || {}).forEach((key) => {
      const value = values[key];
      attributes[key] = Array.isArray(value)
        ? { type: "array", default: clone(value) }
        : { type: "string", default: value == null ? "" : String(value) };
    });
    return attributes;
  }

  function ImageControl(props) {
    return h("div", null,
      h(TextControl, Object.assign({}, controlProps, {
        label: props.label,
        help: "Paste an image address, or choose one from the media library.",
        value: props.value || "",
        onChange: props.onChange,
      })),
      h(MediaUploadCheck, null,
        h(MediaUpload, {
          onSelect: (media) => props.onChange((media && media.url) || ""),
          allowedTypes: ["image"],
          render: (obj) => h(Button, { variant: "secondary", onClick: obj.open }, props.value ? "Replace image" : "Choose image"),
        })
      )
    );
  }

  function Field(props) {
    const field = props.field;
    if (field.type === "image") {
      return h(ImageControl, { label: field.label, value: props.value, onChange: props.onChange });
    }
    const Control = field.type === "textarea" ? TextareaControl : TextControl;
    return h(Control, Object.assign({}, controlProps, {
      label: field.label,
      help: field.help,
      rows: field.type === "textarea" ? 4 : undefined,
      value: props.value || "",
      onChange: props.onChange,
    }));
  }

  function blankItem(fields) {
    const item = {};
    fields.forEach((field) => { item[field.key] = ""; });
    return item;
  }

  function summary(item, index) {
    return item.title || item.label || item.q || item.heading || ("Item " + (index + 1));
  }

  function Repeater(props) {
    const [open, setOpen] = wp.element.useState(0);
    const list = Array.isArray(props.items) ? props.items : [];

    function update(index, key, value) {
      props.onChange(list.map((item, itemIndex) => itemIndex === index ? Object.assign({}, item, { [key]: value }) : item));
    }

    function move(index, direction) {
      const nextIndex = index + direction;
      if (nextIndex < 0 || nextIndex >= list.length) return;
      const next = list.slice();
      const row = next[index];
      next[index] = next[nextIndex];
      next[nextIndex] = row;
      props.onChange(next);
      setOpen(nextIndex);
    }

    return h(PanelBody, { title: props.label, initialOpen: false },
      list.map((item, index) => h("div", { key: index, className: "dsl-repeater__item" },
        h("button", {
          type: "button",
          className: "dsl-repeater__summary",
          onClick: () => setOpen(open === index ? null : index),
        }, summary(item, index)),
        open === index && h("div", { className: "dsl-repeater__body" },
          props.fields.map((field) => h(Field, {
            key: field.key,
            field: field,
            value: item[field.key] || "",
            onChange: (value) => update(index, field.key, value),
          })),
          h("div", { className: "dsl-repeater__actions" },
            h(Button, { variant: "secondary", disabled: index === 0, onClick: () => move(index, -1) }, "Up"),
            h(Button, { variant: "secondary", disabled: index === list.length - 1, onClick: () => move(index, 1) }, "Down"),
            h(Button, {
              isDestructive: true,
              variant: "link",
              onClick: () => {
                props.onChange(list.filter((_, itemIndex) => itemIndex !== index));
                setOpen(null);
              },
            }, "Remove")
          )
        )
      )),
      h(Button, {
        variant: "primary",
        onClick: () => {
          props.onChange(list.concat([blankItem(props.fields)]));
          setOpen(list.length);
        },
      }, "Add")
    );
  }

  function Edit(props) {
    const config = props.config;
    const attributes = props.attributes;
    const setAttributes = props.setAttributes;
    return h(Fragment, null,
      h(InspectorControls, null,
        h(PanelBody, { title: "Content", initialOpen: true },
          h("p", { className: "dsl-editor-help" }, "Edit this section here. The preview matches the live page."),
          (config.fields || []).map((field) => h(Field, {
            key: field.key,
            field: field,
            value: attributes[field.key] || "",
            onChange: (value) => setAttributes({ [field.key]: value }),
          }))
        ),
        (config.repeaters || []).map((repeater) => h(Repeater, {
          key: repeater.key,
          label: repeater.label,
          fields: repeater.fields,
          items: attributes[repeater.key],
          onChange: (items) => setAttributes({ [repeater.key]: items }),
        }))
      ),
      h("div", useBlockProps({ className: "dsl-editor-preview" }),
        ServerSideRender
          ? h(ServerSideRender, { block: config.name, attributes: attributes, httpMethod: "POST" })
          : h("p", null, config.title)
      )
    );
  }

  blocks.forEach((config) => {
    if (getBlockType(config.name)) return;
    registerBlockType(config.name, {
      apiVersion: 3,
      title: config.title,
      description: config.description,
      icon: config.icon,
      category: "dsl",
      attributes: attributesFrom(defaults[config.defaults] || {}),
      supports: { html: false, anchor: true, align: ["full"] },
      edit: (props) => h(Edit, Object.assign({}, props, { config: config })),
      save: () => null,
    });
  });
})();
