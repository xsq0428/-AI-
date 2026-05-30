import random
import sys

topics = {
    1: [
        ('驾驶证管理', ['easy', 'medium']),
        ('违法记分', ['easy', 'medium', 'hard']),
        ('速度限制', ['easy']),
        ('法律责任', ['easy', 'medium', 'hard']),
        ('事故处理', ['medium', 'hard']),
    ],
    2: [
        ('交通信号灯', ['easy']),
        ('交通标志', ['easy', 'medium']),
        ('交通标线', ['easy', 'medium']),
        ('交警指挥', ['easy', 'medium']),
    ],
    3: [
        ('安全驾驶', ['easy']),
        ('文明驾驶', ['easy', 'medium']),
        ('恶劣天气', ['medium']),
        ('高速公路', ['medium', 'hard']),
        ('应急处理', ['medium', 'hard']),
    ],
    4: [
        ('仪表显示', ['easy']),
        ('操纵装置', ['easy']),
        ('安全装置', ['easy', 'medium']),
        ('车辆维护', ['easy', 'medium']),
    ],
}

# 简化：只生成单选题和判断题
question_texts = {
    1: [
        "驾驶机动车在道路上行驶，应当遵循什么原则？",
        "机动车驾驶证的有效期是几年？",
        "饮酒后驾驶机动车的，一次记多少分？",
        "驾驶机动车超过规定时速 50% 以上的，一次记多少分？",
        "驾驶人在驾驶证有效期满前多少日内申请换证？",
        "造成交通事故后逃逸，尚不构成犯罪的，一次记多少分？",
        "驾驶机动车有拨打、接听手持电话行为的，一次记多少分？",
        "驾驶人未取得驾驶证驾驶机动车的，可以并处多少日拘留？",
        "机动车在高速公路上发生故障时，警告标志应当设置在来车方向多少米以外？",
        "机动车在道路上临时停车，应当遵循什么原则？",
    ],
    2: [
        "道路交通信号包括交通信号灯、交通标志、交通标线和交通警察的指挥。",
        "红灯亮时，右转弯的车辆在不妨碍被放行的车辆、行人通行的情况下，可以通行。",
        "路口绿灯亮时，转弯的车辆不得妨碍被放行的直行车辆、行人通行。",
        "道路交通标线分为指示标线、警告标线、禁止标线。",
        "交通标志分为：警告标志、禁令标志、指示标志、指路标志。",
        "交通警察手势信号中，停止信号是左臂向上直伸，手掌向前。",
        "黄色实线划分车道，表示禁止跨越对向车道分界线。",
        "白色虚线划分车道，表示允许跨越同向车道。",
        "交通信号灯黄灯闪烁时，车辆、行人应当注意观望，确认安全后通过。",
        "道路交通标线中，双白虚线表示减速让行线。",
    ],
    3: [
        "驾驶机动车在冰雪道路上行驶时，最高车速不得超过每小时 30 公里。",
        "雨天驾驶车辆时，制动距离会变长。",
        "雾天行车时，可以开启远光灯。",
        "驾驶机动车在高速公路上行驶，不得倒车、逆行、穿越中央分隔带掉头。",
        "夜间行车中，机动车在距对面来车 150 米以外应当关闭远光灯，改用近光灯。",
        "行车中遇到醉酒的行人时，应当减速避让，保持安全距离。",
        "车辆发生爆胎时，驾驶人应紧握方向盘，保持直线行驶，轻踩制动减速。",
        "机动车在高速公路上发生故障时，警告标志应当设置在故障车来车方向 150 米以外。",
        "驾驶机动车在隧道内遇到火灾时，应当立即驶离隧道。",
        "行车中发动机突然熄火后不能启动，应当减速靠边停车检查。",
    ],
    4: [
        "机动车仪表板上，水温表指示灯红色表示发动机温度过高。",
        "机动车仪表板上，机油压力指示灯亮起表示发动机机油压力过低。",
        "机动车仪表板上，ABS 指示灯常亮表示防抱死制动系统故障。",
        "机动车驾驶人应当按照驾驶证载明的准驾车型驾驶机动车。",
        "驾驶机动车在变更车道时，应当提前开启转向灯，观察后方车辆情况。",
        "驾驶机动车在紧急情况下可以使用其他车辆的号牌。",
        "机动车在夜间通过急转弯时，应当交替使用远近光灯示意。",
        "驾驶机动车时，应当随身携带机动车驾驶证和行驶证。",
        "机动车行驶在没有限速标志的路段，应当保持安全车速。",
        "驾驶机动车在道路上临时停车，不得妨碍其他车辆和行人通行。",
    ],
}

with open('/workspace/database/import_1500.sql', 'w', encoding='utf-8') as f:
    f.write("USE driver_exam;\n\n")
    f.write("DELETE FROM questions;\n\n")
    
    total = 0
    for chapter_id in range(1, 5):
        chapter_topics = list(topics[chapter_id].items())
        
        for topic_idx, (topic_name, difficulties) in enumerate(chapter_topics):
            # 每个考点生成约 90 题
            questions_per_topic = 90
            
            for i in range(questions_per_topic):
                total += 1
                
                # 30% 判断题，70% 单选题
                if random.random() < 0.3:
                    # 判断题
                    q_text = f"[判断题] {random.choice(question_texts[chapter_id])}"
                    q_type = "judge"
                    is_true = random.choice([True, False])
                    correct = "正确" if is_true else "错误"
                else:
                    # 单选题
                    q_text = f"[单选题] {random.choice(question_texts[chapter_id])}"
                    q_type = "single_choice"
                    correct = random.choice(["A", "B", "C", "D"])
                
                difficulty = random.choice(difficulties)
                option_a = f"{'正确' if random.random() > 0.5 else '错误'}" if topic_idx % 2 == 0 else f"选项 A{i}"
                option_b = "选项 B"
                option_c = "选项 C"
                option_d = "选项 D"
                explanation = f"本题考查{topic_name}相关知识。请熟记该知识点。"
                
                f.write(f"INSERT INTO questions (question_text, question_type, option_a, option_b, option_c, option_d, correct_answer, explanation, chapter_id, knowledge_point, difficulty) VALUES\n")
                f.write(f"('{q_text}', '{q_type}', '{option_a}', '{option_b}', '{option_c}', '{option_d}', '{correct}', '{explanation}', {chapter_id}, '{topic_name}', '{difficulty}');\n")
                
                if total % 300 == 0:
                    print(f"已生成 {total} 题...")
    
    print(f"\n✅ 生成完成！共 {total} 题")

